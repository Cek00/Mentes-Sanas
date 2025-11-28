let archivosGlobal = [];

// === CONFIGURACIÓN DE TIPOS DE ARCHIVO ===
const tiposArchivo = {
    'imagen': {
        extensiones: ['.jpg', '.jpeg', '.png', '.gif'],
        accept: 'image/jpeg,image/png,image/gif',
        texto: 'Solo imágenes: JPG, JPEG, PNG, GIF'
    },
    'pdf': {
        extensiones: ['.pdf'],
        accept: 'application/pdf',
        texto: 'Solo archivos PDF'
    },
    'documento': {
        extensiones: ['.doc', '.docx'],
        accept: 'application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        texto: 'Solo documentos Word: DOC, DOCX'
    },
    'excel': {
        extensiones: ['.xls', '.xlsx'],
        accept: 'application/vnd.ms-excel,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        texto: 'Solo hojas de cálculo: XLS, XLSX'
    },
    'video': {
        extensiones: ['.mp4', '.mov', '.avi'],
        accept: 'video/mp4,video/quicktime,video/x-msvideo',
        texto: 'Solo videos: MP4, MOV, AVI'
    },
    'comprimido': {
        extensiones: ['.zip', '.rar'],
        accept: 'application/zip,application/x-rar-compressed',
        texto: 'Solo archivos comprimidos: ZIP, RAR'
    },
    'otro': {
        extensiones: ['.txt', '.csv', '.json', '.xml'],
        accept: 'text/plain,text/csv,application/json,application/xml',
        texto: 'Otros archivos: TXT, CSV, JSON, XML'
    }
};

// === CAMBIO DE TIPO DE ARCHIVO ===
document.getElementById('tipoArchivo').addEventListener('change', function() {
    const tipo = this.value;
    const inputArchivo = document.getElementById('inputArchivo');
    const textoAyuda = document.getElementById('textoAyuda');

    if (tipo && tiposArchivo[tipo]) {
        inputArchivo.disabled = false;
        inputArchivo.value = '';
        inputArchivo.accept = tiposArchivo[tipo].accept;
        textoAyuda.textContent = tiposArchivo[tipo].texto;
        textoAyuda.className = 'form-text text-success';
    } else {
        inputArchivo.disabled = true;
        inputArchivo.value = '';
        inputArchivo.accept = '';
        textoAyuda.textContent = 'Primero seleccione el tipo de archivo';
        textoAyuda.className = 'form-text';
    }
});

// === SUBIR ARCHIVO ===
document.getElementById('formSubirArchivo').addEventListener('submit', function(e) {
    e.preventDefault();

    const tipo = document.getElementById('tipoArchivo').value;
    const archivo = document.getElementById('inputArchivo').files[0];

    if (!archivo) return alert('Debe seleccionar un archivo');

    const extension = '.' + archivo.name.split('.').pop().toLowerCase();
    if (tiposArchivo[tipo] && !tiposArchivo[tipo].extensiones.includes(extension)) {
        alert(`Archivo no válido. ${tiposArchivo[tipo].texto}`);
        return;
    }

    const formData = new FormData(this);
    formData.append('ope', 'SaVe');

    const btn = this.querySelector('button[type="submit"]');
    const btnOriginal = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-1"></i> Subiendo...';

    document.getElementById('mensajeSubida').innerHTML =
        '<div class="alert alert-info"><i class="fa-solid fa-circle-notch fa-spin me-2"></i>Subiendo archivo...</div>';

    fetch('home.php?pg=arch', {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        const alertClass = data.status === 'success' ? 'success' : 'danger';
        const icon = data.status === 'success' ? 'check-circle' : 'exclamation-triangle';

        document.getElementById('mensajeSubida').innerHTML =
            `<div class="alert alert-${alertClass}">
                <i class="fa-solid fa-${icon} me-2"></i>${data.msg}
            </div>`;

        if (data.status === 'success') {
            setTimeout(() => {
                this.reset();
                document.getElementById('inputArchivo').disabled = true;
                bootstrap.Modal.getInstance(document.getElementById('modalSubirArchivo')).hide();
                document.getElementById('mensajeSubida').innerHTML = '';
                recargarArchivos();
            }, 1500);
        }
    })
    .catch(err => {
        console.error('Error:', err);
        document.getElementById('mensajeSubida').innerHTML =
            '<div class="alert alert-danger"><i class="fa-solid fa-exclamation-triangle me-2"></i>Error de conexión</div>';
    })
    .finally(() => {
        btn.disabled = false;
        btn.innerHTML = btnOriginal;
    });
});

// === RECARGAR ARCHIVOS ===
function recargarArchivos() {
    const cont = document.getElementById('listaArchivos');
    cont.innerHTML = `
        <div class="text-center py-4">
            <div class="spinner-border text-primary" role="status"></div>
            <p class="mt-2">Cargando archivos...</p>
        </div>`;

    fetch('home.php?pg=arch&ope=getArc')
        .then(res => res.json())
        .then(data => {
            if (!data.data || data.data.length === 0) {
                cont.innerHTML = `
                    <div class="text-center py-5 text-muted">
                        <i class="fa-solid fa-folder-open fa-4x mb-3"></i>
                        <p>No hay archivos subidos todavía.</p>
                    </div>`;
                archivosGlobal = [];
                return;
            }
            archivosGlobal = data.data;
            mostrarArchivos(archivosGlobal);
        })
        .catch(err => {
            console.error('Error:', err);
            cont.innerHTML = `
                <div class="alert alert-danger">
                    <i class="fa-solid fa-exclamation-triangle me-2"></i>Error al cargar archivos
                </div>`;
        });
}

// === DETERMINAR TIPO DE ARCHIVO ===
function determinarTipo(urlarchivo) {
    const ext = '.' + urlarchivo.split('.').pop().toLowerCase();
    for (let tipo in tiposArchivo) {
        if (tiposArchivo[tipo].extensiones.includes(ext)) return tipo;
    }
    return 'otro';
}

// === MOSTRAR ARCHIVOS ===
function mostrarArchivos(archivos) {
    const cont = document.getElementById('listaArchivos');
    archivos.sort((a,b) => new Date(b.fecha_subida) - new Date(a.fecha_subida));
    cont.innerHTML = '';

    archivos.forEach(dt => {
        const ext = dt.urlarchivo.split('.').pop().toLowerCase();
        const tipoArchivo = determinarTipo(dt.urlarchivo);
        let icono = '<i class="fa-solid fa-file fa-3x text-secondary me-3"></i>';

        if (tipoArchivo === 'imagen') {
            icono = `<img src="${dt.urlarchivo}" width="60" height="60" class="me-3 rounded object-fit-cover" onerror="this.src='data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%2260%22 height=%2260%22%3E%3Crect fill=%22%23ddd%22/%3E%3C/svg%3E'">`;
        } else if (tipoArchivo === 'pdf') {
            icono = '<i class="fa-solid fa-file-pdf fa-3x text-danger me-3"></i>';
        } else if (tipoArchivo === 'documento') {
            icono = '<i class="fa-solid fa-file-word fa-3x text-primary me-3"></i>';
        } else if (tipoArchivo === 'excel') {
            icono = '<i class="fa-solid fa-file-excel fa-3x text-success me-3"></i>';
        } else if (tipoArchivo === 'video') {
            icono = '<i class="fa-solid fa-file-video fa-3x text-info me-3"></i>';
        } else if (tipoArchivo === 'comprimido') {
            icono = '<i class="fa-solid fa-file-zipper fa-3x text-warning me-3"></i>';
        }

        const fecha = new Date(dt.fecha_subida).toLocaleString('es-CO', {
            year: 'numeric', month: 'short', day: 'numeric',
            hour: '2-digit', minute: '2-digit'
        });

        cont.innerHTML += `
            <div class="card mb-2 archivo-item" data-tipo="${tipoArchivo}" data-nombre="${dt.nomarc.toLowerCase()}">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        ${icono}
                        <div class="flex-grow-1">
                            <h6 class="mb-1">${dt.nomarc}</h6>
                            <small class="text-muted">
                                <i class="fa-solid fa-clock me-1"></i>${fecha} |
                                <span class="badge bg-secondary">${ext.toUpperCase()}</span>
                            </small>
                        </div>
                        <div class="btn-group">
                            <a href="${dt.urlarchivo}" target="_blank" class="btn btn-sm btn-outline-primary" title="Ver/Descargar">
                                <i class="fa-solid fa-eye"></i>
                            </a>
                            <button class="btn btn-sm btn-outline-warning" onclick="editarArchivo('${dt.idarc}')" title="Editar">
                                <i class="fa-solid fa-edit"></i>
                            </button>
                            <button class="btn btn-sm btn-outline-danger" onclick="eliminarArchivo('${dt.idarc}', '${dt.nomarc}')" title="Eliminar">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>`;
    });
}

// === ELIMINAR ARCHIVO ===
function eliminarArchivo(idarc, nombre) {
    if (!confirm(`¿Está seguro de eliminar el archivo "${nombre}"?`)) return;

    fetch(`home.php?pg=arch&ope=eLi&idarc=${idarc}`)
        .then(res => res.json())
        .then(data => {
            alert(data.msg);
            if (data.status === 'success') recargarArchivos();
        })
        .catch(err => {
            console.error('Error:', err);
            alert('Error al eliminar el archivo');
        });
}

// === CARGAR AL ABRIR MODAL ===
document.getElementById('modalCarpeta').addEventListener('shown.bs.modal', recargarArchivos);
