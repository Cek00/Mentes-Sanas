// Mostrar modal
function abrirModal(id) {
    const modal = document.getElementById("responderModal" + id);
    const bootstrapModal = new bootstrap.Modal(modal);
    bootstrapModal.show();
}

// Agregar comentario dinámico
function agregarComentario(e, id) {
    e.preventDefault();

    const textarea = document.getElementById("textoComentario" + id);
    const texto = textarea.value.trim();
    if (texto === "") return;

    const contenedor = document.getElementById("comentarios" + id);

    // Crear elemento comentario
    const comentarioDiv = document.createElement("div");
    comentarioDiv.className = "border p-2 rounded mb-2 bg-light";
    comentarioDiv.innerHTML = `
        <p class="mb-1"><strong>Usuario actual</strong>: <span class="comentario-texto">${texto}</span></p>
        <div class="d-flex justify-content-end gap-2">
            <button class="btn btn-sm btn-outline-primary" onclick="editarComentario(this)">Editar</button>
            <button class="btn btn-sm btn-outline-danger" onclick="eliminarComentario(this)">Eliminar</button>
        </div>
    `;

    contenedor.appendChild(comentarioDiv);

    // Limpiar textarea y cerrar modal
    textarea.value = "";
    bootstrap.Modal.getInstance(document.getElementById("responderModal" + id)).hide();
}

//Editar comentario
function editarComentario(btn) {
    const textoSpan = btn.parentElement.previousElementSibling.querySelector(".comentario-texto");
    const nuevoTexto = prompt("Editar comentario:", textoSpan.textContent);
    if (nuevoTexto !== null) textoSpan.textContent = nuevoTexto;
}

//Eliminar comentario
function eliminarComentario(btn) {
    if (confirm("¿Eliminar este comentario?")) {
        btn.closest(".border").remove();
    }
}

//Confirmación eliminar publicación
function eliminar() {
    return confirm("¿Seguro que deseas eliminar esta publicación?");
}
