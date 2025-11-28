<?php
// Variables seguras
$idfor = isset($_POST['idfor']) ? $_POST['idfor'] : ""; 
$dtOne = isset($dtOne) ? $dtOne : [];
$dtAll = isset($dtAll) ? $dtAll : [];

// Cargar controlador
require_once("controllers/ccom.php");
?>

<!-- ✅ TOASTR CSS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css"/>

<!-- ✅ MODAL BOOTSTRAP -->
<div class="modal fade" id="modalComentarios" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content" style="border-radius:15px;">

            <!-- ✅ Encabezado -->
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">Comentarios del Foro</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <!-- ✅ Cuerpo del Modal -->
            <div class="modal-body">

                <!-- ✅ FORMULARIO COMENTARIO -->
                <form id="frmComentario" method="POST">
                    <input type="hidden" name="idcom" id="idcom" 
                        value="<?php echo !empty($dtOne) ? $dtOne[0]['idcom'] : ""; ?>">

                    <input type="hidden" name="idfor" id="idfor" value="<?=$idfor;?>">
                    <input type="hidden" name="ope" id="ope" value="SaVe">

                    <div class="form-group mb-3">
                        <label for="texto" class="fw-bold">Comentario</label>
                        <textarea name="texto" id="texto" class="form-control border-success" 
                            required><?=!empty($dtOne) ? htmlspecialchars($dtOne[0]['texto']) : "";?></textarea>
                    </div>

                    <div class="form-group mb-3">
                        <label for="idusu" class="fw-bold">Usuario</label>
                        <input type="text" name="idusu" id="idusu" class="form-control border-success"
                               value="<?= $_SESSION['nomusu']; ?>" readonly>
                    </div>

                    <button type="submit" class="btn btn-success">Guardar</button>
                    <button type="button" class="btn btn-secondary" onclick="resetForm()">Cancelar</button>
                </form>

                <hr>

                <!-- ✅ LISTA DE COMENTARIOS -->
                <div class="row" id="contenedorComentarios">
                    <?php if (!empty($dtAll)) { 
                        foreach ($dtAll as $dt) { ?>
                            <div class="col-md-12 mb-3">
                                <div class="card p-3 shadow-sm comentario-card">

                                    <p class="fw-bold"><?=htmlspecialchars($dt['texto'])?></p>

                                    <small class="text-muted">
                                        Autor: <?=htmlspecialchars($dt['nomusu'])?> |
                                        Fecha: <?=htmlspecialchars($dt['feccom'])?>
                                    </small>

                                    <div class="text-end mt-2">

                                        <!-- ✅ EDITAR -->
                                        <a href="javascript:void(0);" 
                                            onclick="editarComentario(<?=$dt['idcom'];?>)" 
                                            class="text-success me-3 btn-edit">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </a>

                                        <!-- ✅ ELIMINAR -->
                                        <a href="javascript:void(0);" 
                                           onclick="eliminarComentario(<?=$dt['idcom'];?>)" 
                                           class="text-danger btn-del">
                                            <i class="fa-solid fa-trash-can"></i>
                                        </a>

                                    </div>
                                </div>
                            </div>
                    <?php } } else { ?>
                        <div class="alert alert-warning">
                            No hay comentarios para este foro.
                        </div>
                    <?php } ?>
                </div>

            </div>

        </div>
    </div>
</div>

<!-- ✅ TOASTR JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

<!-- ✅ Scripts AJAX -->
<script>

/* ✅ Guardar comentario */
$("#frmComentario").on("submit", function(e){
    e.preventDefault();

    $.ajax({
        url: "controllers/ccom.php",
        type: "POST",
        data: $(this).serialize(),
        success: function(res){
            $("#modalComentarios").modal("hide");
            toastr.success("Comentario guardado");
            cargarComentarios();
        }
    });
});

/* ✅ Editar */
function editarComentario(id){
    $.post("controllers/ccom.php", {ope: "eDi", idcom: id}, function(res){
        $("#modalComentarios .modal-content").html(res);
        toastr.info("Editando comentario");
    });
}

/* ✅ Eliminar */
function eliminarComentario(id){
    if(confirm("¿Eliminar este comentario?")){
        $.post("controllers/ccom.php", {ope: "eLi", idcom: id}, function(){
            toastr.warning("Comentario eliminado");
            cargarComentarios();
        });
    }
}

function resetForm(){
    $("#frmComentario")[0].reset();
    $("#idcom").val("");
    $("#ope").val("SaVe");
}

</script>