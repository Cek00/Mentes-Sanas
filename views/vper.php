<?php 
// Controlador del módulo de Perfiles
include("controllers/cper.php"); 

// Título de la página con ícono
tit("Perfil");
?>

<?php if($_SESSION['insper']==1){ // Verifica si el usuario tiene permiso para insertar ?>
<div>
    <!-- Formulario para crear o editar perfiles -->
    <form name="frm1" action="home.php?pg=<?=$pg;?>" method="post">
        <div class="row">

            <!-- Nombre del perfil -->
            <div class="form-group col-md-6">
                <label>Nombre de Perfil</label>
                <input type="text" name="nomper" id="nomper" class="form-control" 
                    value="<?php if($dtOne) echo $dtOne[0]['nomper']; ?>" required>
            </div>

            <!-- Página inicial asignada al perfil -->
            <div class="form-group col-md-6">
                <label for="pgini">Página Inicial</label>
                <select name="pgini" id="pgini" class="form-control form select">
                    <?php if($dtPag) foreach($dtPag as $dp){ ?>
                        <option value="<?= $dp['idpag']; ?>" 
                            <?php if($dtOne && $dp['idpag']==$dtOne[0]['pgini']) echo "selected";?>>
                            <?= $dp['idpag']."_".$dp['nompag']; ?>
                        </option>
                    <?php } ?>
                </select>
            </div>

            <!-- Permisos del perfil -->
            <div class="form-group col-md-3">
                <label for="mospag">Permite Insertar</label>
                <select name="insper" id="insper" class="form-select">
                    <option value="1" <?php if($dtOne && $dtOne[0]['insper']==1) echo "selected"; ?>>Sí</option>
                    <option value="2" <?php if($dtOne && $dtOne[0]['insper']==2) echo "selected"; ?>>No</option>
                </select>
            </div>

            <div class="form-group col-md-3">
                <label for="updper">Permite Editar</label>
                <select name="updper" id="updper" class="form-select">
                    <option value="1" <?php if($dtOne && $dtOne[0]['updper']==1) echo "selected"; ?>>Sí</option>
                    <option value="2" <?php if($dtOne && $dtOne[0]['updper']==2) echo "selected"; ?>>No</option>
                </select>
            </div>

            <div class="form-group col-md-3">
                <label for="eliper">Permite Eliminar</label>
                <select name="eliper" id="eliper" class="form-select">
                    <option value="1" <?php if($dtOne && $dtOne[0]['eliper']==1) echo "selected"; ?>>Sí</option>
                    <option value="2" <?php if($dtOne && $dtOne[0]['eliper']==2) echo "selected"; ?>>No</option>
                </select>
            </div>

            <!-- Botones de acción -->
            <div class="form-group col-md-6">
                <br>
                <input type="submit" value="Guardar" class="btn btn-base">
                <input type="hidden" name="ope" value="save">
                <input type="hidden" name="idper" value="<?php if($dtOne) echo $dtOne[0]['idper']; ?>">
            </div>

        </div>
    </form>
    <br>
</div>
<?php } ?>

<!-- Tabla de perfiles existentes -->
<div class="table-responsive">

    <table id="example" class="table table-striped">
        <thead>
            <tr>
                <th>Perfil</th>
                <th>Ins</th>
                <th>Actualizar</th>
                <th>Eliminar</th>
                <th>Acciones</th>
            </tr>
        </thead>

        <tbody>
        <?php if($dtAll){ foreach($dtAll as $dt){?>
            <tr>
                <!-- Información general del perfil -->
                <td>
                    <?= $dt["idper"]; ?> - <?= $dt["nomper"]; ?><br>
                    <small><small>
                        <strong>Página Inicial: </strong>
                        <?= $dt["pgini"]; ?> - <?= $dt["nompag"]; ?>
                        <i class="<?= $dt["icopag"]; ?>"></i>
                    </small></small>
                </td>

                <!-- Permiso de insertar -->
                <td>
                    <?php if($dt["insper"]==1){ ?>
                        <a href="home.php?pg=<?= $pg; ?>&ope=act&insper=2&idper=<?= $dt["idper"]; ?>" title="Desactivar">
                            <i class="fa-solid fa-circle-check fa-2x" style="color: #32dbae;"></i>
                        </a>
                    <?php }else{ ?>
                        <a href="home.php?pg=<?= $pg; ?>&ope=act&insper=1&idper=<?= $dt["idper"]; ?>" title="Activar">
                            <i class="fa-solid fa-circle-xmark fa-2x" style="color: #DC3545;"></i>
                        </a>
                    <?php } ?>
                </td>

                <!-- Permiso de actualizar -->
                <td>
                    <?php if($dt["updper"]==1){ ?>
                        <a href="home.php?pg=<?= $pg; ?>&ope=act&updper=2&idper=<?= $dt["idper"]; ?>" title="Desactivar">
                            <i class="fa-solid fa-circle-check fa-2x" style="color: #32dbae;"></i>
                        </a>
                    <?php }else{ ?>
                        <a href="home.php?pg=<?= $pg; ?>&ope=act&updper=1&idper=<?= $dt["idper"]; ?>" title="Activar">
                            <i class="fa-solid fa-circle-xmark fa-2x" style="color: #DC3545;"></i>
                        </a>
                    <?php } ?>
                </td>

                <!-- Permiso de eliminar -->
                <td>
                    <?php if($dt["eliper"]==1){ ?>
                        <a href="home.php?pg=<?= $pg; ?>&ope=act&eliper=2&idper=<?= $dt["idper"]; ?>" title="Desactivar">
                            <i class="fa-solid fa-circle-check fa-2x" style="color: #32dbae;"></i>
                        </a>
                    <?php }else{ ?>
                        <a href="home.php?pg=<?= $pg; ?>&ope=act&eliper=1&idper=<?= $dt["idper"]; ?>" title="Activar">
                            <i class="fa-solid fa-circle-xmark fa-2x" style="color: #DC3545;"></i>
                        </a>
                    <?php } ?>
                </td>

                <!-- Acciones de edición y eliminación + botón de páginas -->
                <td>

                    <!-- BOTÓN VER PÁGINAS DEL PERFIL -->
                    <a href="#" data-bs-toggle="modal" data-bs-target="#modalPerPag<?= $dt['idper']; ?>"
                    title="Páginas asignadas">
                        <i class="fa-solid fa-clipboard-check fa-2x" style="color:#32dbae;"></i>
                    </a>

                    <?php if($_SESSION["updper"]==1){ ?>
                        <a href="home.php?pg=<?=$pg;?>&ope=edi&idper=<?=$dt['idper'];?>" title="Editar">
                            <i class="fa-solid fa-pen-to-square fa-2x" style="color: #1E90FF"></i>
                        </a>
                        <a href="home.php?pg=<?=$pg;?>&ope=eli&idper=<?=$dt['idper'];?>" 
                            title="Eliminar" 
                            onclick="return eliminar('perfil','<?=$dt['idper'];?>','<?=$dt['nomper'];?>');">
                            <i class="fa-solid fa-trash-can fa-2x" style="color:#DC3545"></i>
                        </a>
                    <?php } ?>
                </td>
            </tr>

            <!-- PER × PAG -->
            <?php
            $mper->setIdper($dt['idper']);
            $actuales = $mper->getPerxPagByIdPer($dt['idper']);
            $idsActuales = $actuales;
            ?>

            <div class="modal fade" id="modalPerPag<?= $dt['idper']; ?>" tabindex="-1">
                <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                    <div class="modal-content">

                        <div class="modal-header">
                            <h5 class="modal-title">Páginas del Perfil: <?= $dt['nomper']; ?></h5>
                            <button class="btn-close" data-bs-dismiss="modal"></button>
                        </div>

                        <form action="home.php?pg=<?= $pg; ?>" method="POST">
                            <div class="modal-body">

                                <?php foreach($dtPag as $p){ ?>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" 
                                            name="idpag[]" value="<?= $p['idpag']; ?>"
                                            <?= in_array($p['idpag'], $idsActuales) ? "checked" : ""; ?>>
                                        <label class="form-check-label">
                                            <i class="<?= $p['icopag']; ?>"></i> 
                                            <?= $p['nompag']; ?>
                                        </label>
                                    </div>
                                <?php } ?>

                                <input type="hidden" name="idper" value="<?= $dt['idper']; ?>">
                                <input type="hidden" name="ope" value="savePerxPag">

                            </div>

                            <div class="modal-footer">
                                <button class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                                <button class="btn btn-base">Guardar</button>
                            </div>

                        </form>

                    </div>
                </div>
            </div>

        <?php } } ?>
        </tbody>

        <tfoot>
            <tr>
                <th>Perfil</th>
                <th>Ins</th>
                <th>Actualizar</th>
                <th>Eliminar</th>
                <th>Acciones</th>
            </tr>
        </tfoot>
    </table>

</div>

