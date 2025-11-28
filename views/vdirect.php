<?php

// Variables seguras
$filterubi = isset($_POST['filterubi']) ? $_POST['filterubi'] : "";
$pg = isset($_GET['pg']) ? $_GET['pg'] : 'vdirect';
$dtOne = isset($dtOne) ? $dtOne : [];
$dtAll = isset($dtAll) ? $dtAll : [];

// Conexión
require_once("controllers/cdirect.php");
tit("Directorio de Líneas de Ayuda");
?>

<div class="container">
    <!-- FILTRO POR UBICACIÓN -->
    <form method="POST" action="home.php?pg=<?=$pg;?>">
        <div class="row">
            <div class="form-group col-md-6">
                <label for="filterubi">Filtrar por Ubicación:</label>
                <select name="filterubi" id="filterubi" class="form-control" onchange="this.form.submit()">
                    <option value="">-- Mostrar Todas --</option>
                    <?php
                    $modelo = new Conexion();
                    $conexion = $modelo->get_conexion();
                    $res = $conexion->query("SELECT idubi, nomubi, depubi FROM ubicacion ORDER BY depubi, nomubi");
                    foreach ($res as $ubi) {
                        $sel = ($filterubi == $ubi['idubi']) ? "selected" : "";
                        echo "<option value='{$ubi['idubi']}' $sel>" . htmlspecialchars($ubi['nomubi']) . " - " . htmlspecialchars($ubi['depubi']) . "</option>";
                    }
                    ?>
                </select>
            </div>
        </div>
    </form>

    <br>

    <!-- FORMULARIO DE REGISTRO / EDICIÓN -->
    <?php if (isset($_SESSION['insper']) && $_SESSION['insper'] == 1) { ?>
        <form name="frm1" action="home.php?pg=<?=$pg;?>" method="POST">
            <div class="row">
                <div class="form-group col-md-6">
                    <label for="nomdir">Nombre Línea</label>
                    <input type="text" name="nomdir" id="nomdir" class="form-control" 
                           value="<?php echo isset($dtOne[0]['nomdir']) ? htmlspecialchars($dtOne[0]['nomdir']) : ''; ?>" required>
                </div>

                <div class="form-group col-md-6">
                    <label for="emaildir">Email</label>
                    <input type="email" name="emaildir" id="emaildir" class="form-control" 
                           value="<?php echo isset($dtOne[0]['emaildir']) ? htmlspecialchars($dtOne[0]['emaildir']) : ''; ?>" required>
                </div>

                <div class="form-group col-md-6">
                    <label for="teldir">Teléfono</label>
                    <input type="text" name="teldir" id="teldir" class="form-control" 
                           value="<?php echo isset($dtOne[0]['teldir']) ? htmlspecialchars($dtOne[0]['teldir']) : ''; ?>" required>
                </div>

                <div class="form-group col-md-6">
                    <label for="cordir">Coordinador</label>
                    <input type="text" name="cordir" id="cordir" class="form-control" 
                           value="<?php echo isset($dtOne[0]['cordir']) ? htmlspecialchars($dtOne[0]['cordir']) : ''; ?>">
                </div>

                <div class="form-group col-md-6">
                    <label for="idubi">Ubicación</label>
                    <select name="idubi" id="idubi" class="form-control" required>
                        <option value="">Seleccione</option>
                        <?php
                        $res = $conexion->query("SELECT idubi, nomubi, depubi FROM ubicacion ORDER BY depubi, nomubi");
                        foreach ($res as $ubi) {
                            $selected = (isset($dtOne[0]['idubi']) && $dtOne[0]['idubi'] == $ubi['idubi']) ? "selected" : "";
                            echo "<option value='{$ubi['idubi']}' $selected>" . htmlspecialchars($ubi['nomubi']) . " - " . htmlspecialchars($ubi['depubi']) . "</option>";
                        }
                        ?>
                    </select>
                </div>

                <div class="form-group col-md-6">
                    <br>
                    <input type="hidden" name="iddir" value="<?php echo isset($dtOne[0]['iddir']) ? htmlspecialchars($dtOne[0]['iddir']) : ''; ?>">
                    <input type="hidden" name="ope" value="SaVe">
                    <input type="submit" class="btn btn-base" value="Guardar">
                </div>
            </div>
        </form>
    <?php } ?>

    <!-- TARJETAS DE RESULTADOS -->
    <hr><br>
    <div class="row">
        <?php if (!empty($dtAll)) { 
            foreach ($dtAll as $dt) { ?>
                <div class="col-md-6 mb-4">
                    <div class="card shadow-sm p-3" style="border-left: 4px solid green; border-radius: 10px;">
                        <div class="row">
                            <div class="col-3 d-flex align-items-center justify-content-center">
                                <img src="img/ezperanzas.jpg" alt="Logo" class="img-fluid" style="max-width: 80px;">
                            </div>
                            <div class="col-9">
                                <p class="text-uppercase text-muted mb-0" style="font-size: 0.8rem;">
                                    <?php echo strtoupper(htmlspecialchars($dt['depubi'])); ?> - 
                                    <?php echo strtoupper(htmlspecialchars($dt['nomubi'])); ?> - COLOMBIA
                                </p>
                                <h5 class="mb-1"><?php echo htmlspecialchars($dt['nomdir']); ?></h5>
                                <p class="mb-1"><?php echo htmlspecialchars($dt['emaildir']); ?></p>
                                <p class="mb-1"><?php echo htmlspecialchars($dt['teldir']); ?></p>
                                <p class="mb-1"><?php echo htmlspecialchars($dt['cordir']); ?></p>
                            </div>
                        </div>
                        <div class="d-flex justify-content-end mt-3">
                            <?php if (isset($_SESSION['updper']) && $_SESSION['updper'] == 1) { ?>
                                <a href="home.php?pg=<?=$pg;?>&iddir=<?=$dt['iddir'];?>&ope=eDi" title="Editar" style="color: green;">
                                    <i class="fa-solid fa-pen-to-square fa-2x"></i>
                                </a>
                            <?php } ?>
                            <?php if (isset($_SESSION['eliper']) && $_SESSION['eliper'] == 1) { ?>
                                <a href="home.php?pg=<?=$pg;?>&iddir=<?=$dt['iddir'];?>&ope=eLi" 
                                    title="Eliminar" style="color: darkred;" onclick="return eliminar('directorio','<?=$dt['iddir'];?>','<?=$dt['nomdir'];?>');">
                                    <i class="fa-solid fa-trash-can fa-2x"></i>
                                </a>
                            <?php } ?>
                        </div>
                    </div>
                </div>
        <?php } } else { ?>
            <div class="col-12">
                <div class="alert alert-warning">No hay registros para esta ubicación.</div>
            </div>
        <?php } ?>
    </div>
</div>

<!-- CONFIRMACIÓN DE ELIMINACIÓN -->
<script>
function eliminar(tipo, id, nombre) {
    return confirm(`¿Seguro que deseas eliminar la ${tipo} "${nombre}" con ID ${id}?`);
}
</script>