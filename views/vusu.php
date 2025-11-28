<?php
// Controlador principal de usuarios
require_once("controllers/cusu.php");
?>

<?php 
// Título de la página
tit("Usuarios");
?>

<!-- Formulario para registrar o editar usuarios -->
<form action="home.php?pg=<?= $pg; ?>" method="POST">
    <div class="row">

        <!-- Número de Documento (ndusu) -->
        <div class="form-group col-md-4">
            <label for="ndusu">Número de Documento</label>
            <input type="text" name="ndusu" id="ndusu" class="form-control"
                value="<?= $datOne[0]['ndusu'] ?? ''; ?>">
        </div>

        <!-- Nombre -->
        <div class="form-group col-md-4">
            <label for="nomusu">Nombre</label>
            <input type="text" name="nomusu" id="nomusu" class="form-control"
                value="<?= $datOne[0]['nomusu'] ?? ''; ?>">
        </div>

        <!-- Apellido -->
        <div class="form-group col-md-4">
            <label for="apeusu">Apellido</label>
            <input type="text" name="apeusu" id="apeusu" class="form-control"
                value="<?= $datOne[0]['apeusu'] ?? ''; ?>">
        </div>

        <!-- Teléfono -->
        <div class="form-group col-md-4">
            <label for="telusu">Teléfono</label>
            <input type="text" name="telusu" id="telusu" class="form-control"
                value="<?= $datOne[0]['telusu'] ?? ''; ?>">
        </div>

        <!-- Correo -->
        <div class="form-group col-md-4">
            <label for="corusu">Correo</label>
            <input type="email" name="corusu" id="corusu" class="form-control"
                value="<?= $datOne[0]['corusu'] ?? ''; ?>">
        </div>

        <!-- Contraseña -->
        <div class="form-group col-md-4">
            <label for="conusu">Contraseña</label>
            <input type="password" name="conusu" id="conusu" class="form-control"
                value="">
            <small class="text-muted">Dejar vacío si no desea cambiar la contraseña</small>
        </div>

        <!-- Ubicación -->
        <div class="form-group col-md-4">
            <label for="idubi">Ubicación</label>
            <select name="idubi" class="form-control">
                <option value="">Seleccione...</option>
                <?php
                $con = new conexion();
                $cn = $con->get_conexion();
                $sql = "SELECT idubi, nomubi FROM ubicacion";
                $res = $cn->query($sql);
                foreach ($res as $row) {
                    $sel = (isset($datOne[0]['idubi']) && $datOne[0]['idubi'] == $row['idubi']) ? "selected" : "";
                    echo "<option value='{$row['idubi']}' $sel>{$row['nomubi']}</option>";
                }
                ?>
            </select>
        </div>

        <!-- Rol / Perfil -->
        <div class="form-group col-md-4">
            <label for="idper">Rol</label>
            <select name="idper" class="form-control">
                <option value="">Seleccione...</option>
                <?php
                $res = $cn->query("SELECT idper, nomper FROM perfil");
                foreach ($res as $row) {
                    $sel = (isset($datOne[0]['idper']) && $datOne[0]['idper'] == $row['idper']) ? "selected" : "";
                    echo "<option value='{$row['idper']}' $sel>{$row['nomper']}</option>";
                }
                ?>
            </select>
        </div>

        <!-- Estado -->
        <div class="form-group col-md-4">
            <label for="actusu">Estado</label>
            <select name="actusu" id="actusu" class="form-select">
                <option value="1" <?= (isset($datOne[0]['actusu']) && $datOne[0]['actusu']==1) ? "selected" : ""; ?>>Activo</option>
                <option value="0" <?= (isset($datOne[0]['actusu']) && $datOne[0]['actusu']==0) ? "selected" : ""; ?>>Inactivo</option>
                <option value="3" <?= (isset($datOne[0]['actusu']) && $datOne[0]['actusu']==3) ? "selected" : ""; ?>>Suspendido</option>
            </select>      
        </div>

        <!-- Campos ocultos -->
        <input type="hidden" name="idusu" value="<?= $datOne[0]['idusu'] ?? ''; ?>">
        <input type="hidden" name="ope" value="save">

        <!-- Botón de envío -->
        <div class="form-group col-md-12">
            <br>
            <input type="submit" class="btn btn-base" value="Guardar">
        </div>

    </div>
</form>

<br>

<!-- Tabla de usuarios -->
<div class="table-responsive">
    <table id="example" class="table table-striped">
        <thead>
            <tr>
                <th>No.</th>
                <th>Usuario</th>
                <th>Teléfono</th>
                <th>Correo</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>

        <tbody>
        <?php if($datAll){ foreach($datAll as $dt){ ?>
            <tr>
                <td><?= $dt['idusu']; ?></td>
                <td>
                    <strong>Nombre: </strong><?= $dt['nomusu']; ?> <?= $dt['apeusu']; ?><br>
                    <small><strong>Permisos: </strong><?= $dt["nomper"]; ?></small>
                </td>
                <td><?= $dt['telusu']; ?></td>
                <td><?= $dt['corusu']; ?></td>

                <td>
                    <?php if ((int)$dt['actusu'] === 1): ?>
                        <a href="home.php?pg=<?= $pg; ?>&idusu=<?= $dt['idusu']; ?>&ope=estado&estado=0"
                        title="Desactivar" onclick="return confirm('¿Desactivar este usuario?');">
                            <i class="fa-solid fa-user-xmark fa-2x" style="color:#DC3545;"></i>
                        </a>
                    <?php else: ?>
                        <a href="home.php?pg=<?= $pg; ?>&idusu=<?= $dt['idusu']; ?>&ope=estado&estado=1"
                        title="Activar" onclick="return confirm('¿Activar este usuario?');">
                            <i class="fa-solid fa-user-check fa-2x" style="color:#32dbae;"></i>
                        </a>
                    <?php endif; ?>
                </td>

                <td style="text-align: left;">  
                    <a href="home.php?pg=<?= $pg; ?>&idusu=<?= $dt['idusu']; ?>&ope=edi" title="Editar">
                        <i class="fa-solid fa-user-pen fa-2x" style="color: #32dbae"></i>
                    </a>

                    <a href="home.php?pg=<?= $pg; ?>&idusu=<?= $dt['idusu']; ?>&ope=eli" title="Eliminar" onclick="return confirm('¿Eliminar este usuario?');">
                        <i class="fa-solid fa-trash-can fa-2x" style="color:#DC3545"></i>
                    </a>
                </td>
            </tr>
        <?php }} ?>
        </tbody>
    </table>
</div>