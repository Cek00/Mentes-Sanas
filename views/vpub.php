<?php require_once("controllers/cpub.php"); ?>

<?php tit("Publicaciones"); ?>

<!-- Formulario crear publicación -->
<div class="row mb-4">
    <div class="col-md-8 mx-auto">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">
                    <i class="fa fa-pen-fancy"></i> 
                    <?= isset($datOne) && $datOne ? 'Editar Publicación' : 'Crear Publicación' ?>
                </h5>
                
                <form method="POST" action="home.php?pg=<?=$pg;?>" id="frmPub">
                    <div class="mb-3">
                        <input type="text" id="nompub" name="nompub" class="form-control" placeholder="¿Qué quieres compartir?" required maxlength="255"
                               value="<?= isset($datOne[0]['nompub']) ? htmlspecialchars($datOne[0]['nompub']) : '' ?>">
                    </div>

                    <div class="mb-3">
                        <textarea id="descpub" name="descpub" class="form-control" rows="6" maxlength="5000" placeholder="Cuéntanos más..."><?= isset($datOne[0]['descpub']) ? htmlspecialchars($datOne[0]['descpub']) : '' ?></textarea>
                    </div>

                    <div class="d-flex justify-content-between">
                        <div class="form-check">
                            <input type="hidden" name="actpub" value="0">
                            <input class="form-check-input" type="checkbox" id="actpub" name="actpub" value="1" 
                                   <?= (isset($datOne[0]['actpub']) && $datOne[0]['actpub'] == 1) ? 'checked' : '' ?>>
                            <label class="form-check-label" for="actpub">
                                <i class="fa fa-eye"></i> Hacer visible
                            </label>
                        </div>
                        
                        <button type="submit" class="btn btn-primary" id="btnSave">
                            <i class="fa fa-paper-plane"></i> Publicar
                        </button>
                        <input type="hidden" name="ope" value="save">
                        <input type="hidden" name="idpub" value="<?= isset($datOne[0]['idpub']) ? $datOne[0]['idpub'] : '' ?>">
                        <input type="hidden" id="fecpub" name="fecpub" value="">

                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Feed de publicaciones -->
<div class="row">
    <div class="col-md-8 mx-auto">
        <h5><i class="fa fa-stream"></i> Todas las publicaciones</h5>
        
        <?php if($datAll && count($datAll) > 0): ?>
            <?php foreach($datAll as $pub): ?>
                <div class="card mb-3">
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-2">
                            <div>
                                <h6 class="card-title mb-1"><?= htmlspecialchars($pub['nompub']) ?></h6>
                                <small class="text-muted"><i class="fa fa-calendar"></i> <?= htmlspecialchars($pub['fecpub']) ?></small>
                            </div>
                            <div>
                                <?php if($pub['actpub'] == 1): ?>
                                    <span class="badge bg-success"><i class="fa fa-check-circle"></i> Activo</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary"><i class="fa fa-minus-circle"></i> Inactivo</span>
                                <?php endif; ?>
                            </div>
                        </div>

                        <p class="card-text"><?= nl2br(htmlspecialchars($pub['descpub'])) ?></p>

                        <div class="d-flex gap-2 justify-content-end">
                            <a href="home.php?pg=<?=$pg;?>&ope=edi&idpub=<?=$pub['idpub'];?>" class="btn btn-sm btn-outline-primary">
                                <i class="fa fa-edit"></i> Editar
                            </a>
                            <a href="home.php?pg=<?=$pg;?>&ope=eli&idpub=<?=$pub['idpub'];?>" class="btn btn-sm btn-outline-danger"
                               onclick="return confirm('¿Estás seguro?');">
                                <i class="fa fa-trash"></i> Eliminar
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="alert alert-info text-center">
                <i class="fa fa-inbox"></i> No hay publicaciones aún
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
(function(){
    const form = document.getElementById('frmPub');
    const title = document.getElementById('nompub');
    const btnSave = document.getElementById('btnSave');
    const fecpub = document.getElementById('fecpub');

    form.addEventListener('submit', function(e){
        if(!title.value.trim()){
            e.preventDefault();
            alert('El título es requerido');
            title.focus();
            return false;
        }

        if(fecpub){
            const now = new Date();
            const yyyy = now.getFullYear();
            const mm = String(now.getMonth() + 1).padStart(2, '0');
            const dd = String(now.getDate()).padStart(2, '0');
            fecpub.value = `${yyyy}-${mm}-${dd}`;
        }
        
        btnSave.disabled = true;
        btnSave.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Publicando...';
        return true;
    });
})();
</script>
