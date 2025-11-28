// js/ubicacion.js
let datosColombia = [];

console.log("JS cargado desde js/ubicacion.js");

// Cargar JSON al iniciar la página
document.addEventListener('DOMContentLoaded', function () {
    console.log("Intentando cargar JSON desde assets/...");

    // Ruta correcta: desde views/ → subir a raíz → bajar a assets/
    fetch('assets/colombia.json')
        .then(response => {
            console.log("Respuesta del fetch:", response);
            if (!response.ok) {
                throw new Error(`Error ${response.status}: ${response.statusText}`);
            }
            return response.json();
        })
        .then(data => {
            console.log("JSON cargado correctamente:", data.length, "departamentos");
            datosColombia = data;
            cargarDepartamentos();
        })
        .catch(error => {
            console.error('Error al cargar JSON:', error);
            const select = document.getElementById('depubi');
            if (select) {
                select.innerHTML = '<option>Error: No se pudo cargar</option>';
            }
        });
});

// Llenar departamentos
function cargarDepartamentos() {
    const selectDep = document.getElementById('depubi');
    if (!selectDep) return;

    selectDep.innerHTML = '<option value="">Seleccione un departamento</option>';

    datosColombia.forEach(dep => {
        const option = document.createElement('option');
        option.value = dep.id;
        option.textContent = dep.nombre;
        selectDep.appendChild(option);
    });

    // Preseleccionar si es edición
    const selected = selectDep.getAttribute('data-selected');
    if (selected) {
        selectDep.value = selected;
        cargarMunicipios();
    }
}

// Cargar municipios
function cargarMunicipios() {
    const selectDep = document.getElementById('depubi');
    const selectMun = document.getElementById('nomubi');
    const idDep = selectDep.value;

    if (!selectMun) return;

    selectMun.innerHTML = '<option value="">Cargando...</option>';
    selectMun.disabled = true;

    if (!idDep) {
        selectMun.innerHTML = '<option value="">Seleccione un municipio</option>';
        return;
    }

    const departamento = datosColombia.find(d => d.id == idDep);
    if (!departamento || !departamento.municipios) return;

    selectMun.innerHTML = '<option value="">Seleccione un municipio</option>';
    departamento.municipios.forEach(mun => {
        const option = document.createElement('option');
        option.value = mun.nombre;
        option.textContent = mun.nombre;
        selectMun.appendChild(option);
    });

    selectMun.disabled = false;

    // Preseleccionar municipio si es edición
    const selectedMun = selectMun.getAttribute('data-selected');
    if (selectedMun) {
        selectMun.value = selectedMun;
    }
}