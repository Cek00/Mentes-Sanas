<?php 
require_once("controllers/cfor.php"); 
?>

<?php tit("Foro de Discusion"); ?>

<!-- Formulario para agregar / editar -->
<?php if (isset($_SESSION['insper']) && $_SESSION['insper'] == 1) { ?>
    <form method="POST" action="home.php?pg=135">
        <div class="row">
            <div class="form-group col-md-6">
                <label for="nomfor">Título</label>
                <input type="text" name="nomfor" id="nomfor" class="form-control" 
                    value="<?php if($datOne && isset($datOne[0]['nomfor'])) echo $datOne[0]['nomfor']; ?>" required>
            </div>
            <div class="form-group col-md-6">
                <label for="tipfor">Autor / Tipo</label>
                <input type="text" name="tipfor" id="tipfor" class="form-control" 
                    value="<?php if($datOne && isset($datOne[0]['tipfor'])) echo $datOne[0]['tipfor']; ?>" required>
            </div>
            <div class="form-group col-md-12">
                <label for="arcfor">Contenido / Archivo</label>
                <textarea name="arcfor" id="arcfor" rows="3" class="form-control" required><?php 
                    if($datOne && isset($datOne[0]['arcfor'])) echo $datOne[0]['arcfor']; 
                ?></textarea>
            </div>
            <div class="form-group col-md-12 mt-3">
                <input type="hidden" name="idfor" value="<?php if($datOne && isset($datOne[0]['idfor'])) echo $datOne[0]['idfor']; ?>">
                <input type="hidden" name="ope" value="save">
                <input type="submit" class="btn btn-base" value="<?php echo ($datOne ? 'Actualizar' : 'Publicar'); ?>">
                <?php if($datOne){ ?>
                    <a href="home.php?pg=<?=$pg;?>" class="btn btn-secondary">Cancelar</a>
                <?php } ?>
            </div>
        </div>
    </form>
<?php } ?>

<hr><br>

<!-- Lista de publicaciones -->
<div class="row">
<?php if($datAll){ foreach($datAll as $dt){ ?>
    <div class="col-md-6 mb-4">
        <div class="card shadow-sm border-0" style="border-radius: 12px;">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <h5 class="card-title mb-1"><?= htmlspecialchars($dt['nomfor']); ?></h5>
                    <small class="text-muted">
                        <?= isset($dt['fecha']) ? date("d/m/Y H:i", strtotime($dt['fecha'])) : ''; ?>
                    </small>
                </div>
                <p class="text-muted mb-2" style="font-size: 0.9rem;">Por: <?= htmlspecialchars($dt['tipfor']); ?></p>
                <p class="card-text"><?= nl2br(htmlspecialchars($dt['arcfor'])); ?></p>
                <div class="d-flex justify-content-between mt-3">
                    <div>
                        <a href="home.php?pg=<?=$pg;?>&idfor=<?=$dt['idfor'];?>&ope=edi" 
                        class="btn btn-sm btn-outline-primary me-2" title="Editar">
                            <i class="fa-solid fa-pen-to-square"></i> Editar
                        </a>
                        <a href="home.php?pg=<?=$pg;?>&idfor=<?=$dt['idfor'];?>&ope=eli" 
                        class="btn btn-sm btn-outline-danger" onclick="return eliminar();" title="Eliminar">
                            <i class="fa-solid fa-trash-can"></i> Eliminar
                        </a>
                    </div>
                    <div>
                        <button class="btn btn-sm btn-outline-success me-2">
                            Me gusta
                        </button>
                        <!-- Botón que abre la modal -->
                        <button type="button" class="btn btn-sm btn-outline-info" 
                                onclick="abrirModal(<?=$dt['idfor'];?>)">
                            Responder
                        </button>
                    </div>
                </div>

                <!-- Contenedor donde se mostrarán los comentarios -->
                <div id="comentarios<?=$dt['idfor'];?>" class="mt-3"></div>

            </div>
        </div>
    </div>

    <!-- Modal de Responder -->
    <div class="modal fade" id="responderModal<?=$dt['idfor'];?>" tabindex="-1" aria-labelledby="responderLabel<?=$dt['idfor'];?>" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="responderLabel<?=$dt['idfor'];?>">Responder a <?=htmlspecialchars($dt['nomfor']);?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                <form onsubmit="return agregarComentario(event, <?=$dt['idfor'];?>)">
                    <div class="mb-3">
                        <textarea id="textoComentario<?=$dt['idfor'];?>" class="form-control" rows="3" placeholder="Escribe tu respuesta..." required></textarea>
                    </div>
                    <div class="mt-3">
                        <button type="submit" class="btn btn-primary">Listo</button>
                    </div>
                </form>
            </div>
            </div>
        </div>
    </div>

<?php }} else { ?>
    <div class="col-12">
        <div class="alert alert-warning">No hay publicaciones en el foro.</div>
    </div>
<?php } ?>
</div>

<!-- JS -->
<script src="js/foro.js"></script>
