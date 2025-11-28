<?php
include("controllers/cpag.php");
tit("Páginas");
?>

<!-- ===================== -->
<!-- FORMULARIO DE REGISTRO / EDICIÓN -->
<!-- ===================== -->
<?php if ($_SESSION['insper'] == 1) { ?>
<div class="card mt-3 border-dark shadow-sm">
    <div class="card-header bg-dark text-white">
        <strong><?= isset($dtOne[0]['idpag']) ? "Editar Página" : "Registrar Página"; ?></strong>
    </div>
    <div class="card-body bg-light text-dark">
        <form action="home.php?pg=<?= $pg ?>" name="frm1" method="post">
            <div class="row">
                <!-- ID solo en edición -->
                <?php if (isset($dtOne[0]['idpag'])) { ?>
                    <div class="form-group col-md-3">
                        <label for="idpag" class="fw-bold">No. Página</label>
                        <input type="number" name="idpag" id="idpag" class="form-control border-dark"
                            value="<?= $dtOne[0]['idpag']; ?>" readonly>
                    </div>
                <?php } ?>

                <div class="form-group col-md-6">
                    <label for="nompag" class="fw-bold">Nombre de la página</label>
                    <input type="text" name="nompag" id="nompag" class="form-control border-dark"
                        value="<?= isset($dtOne[0]['nompag']) ? $dtOne[0]['nompag'] : ''; ?>" required>
                </div>

                <div class="form-group col-md-6">
                    <label for="rutpag" class="fw-bold">Ruta</label>
                    <input type="text" name="rutpag" id="rutpag" class="form-control border-dark"
                        value="<?= isset($dtOne[0]['rutpag']) ? $dtOne[0]['rutpag'] : ''; ?>" required>
                </div>

                <div class="form-group col-md-3">
                    <label for="pagmos" class="fw-bold">¿Mostrar?</label>
                    <select name="pagmos" id="pagmos" class="form-control border-dark">
                        <option value="1" <?= (isset($dtOne[0]['pagmos']) && $dtOne[0]['pagmos'] == 1) ? 'selected' : ''; ?>>Sí</option>
                        <option value="0" <?= (isset($dtOne[0]['pagmos']) && $dtOne[0]['pagmos'] == 0) ? 'selected' : ''; ?>>No</option>
                    </select>
                </div>

                <div class="form-group col-md-3">
                    <label for="pagord" class="fw-bold">Orden</label>
                    <input type="number" name="pagord" id="pagord" class="form-control border-dark"
                        value="<?= isset($dtOne[0]['pagord']) ? $dtOne[0]['pagord'] : ''; ?>">
                </div>

                <div class="form-group col-md-6">
                    <label for="icopag" class="fw-bold">Ícono (FontAwesome)</label>
                    <input type="text" name="icopag" id="icopag" class="form-control border-dark"
                        value="<?= isset($dtOne[0]['icopag']) ? $dtOne[0]['icopag'] : ''; ?>">
                </div>

                <div class="form-group col-md-6 mt-4">
                    <input type="submit" value="Guardar" class="btn btn-base">
                    <input type="hidden" name="ope" value="saVe">
                </div>
            </div>
        </form>
    </div>
</div>
<?php } ?>

<hr>

<!-- ===================== -->
<!-- TABLA DE PÁGINAS -->
<!-- ===================== -->
<div class="table-responsive">
    <div class="card mt-3 border-dark shadow-sm">
        <div class="card-header bg-dark text-white">
            <strong>Listado de Páginas</strong>
        </div>
        <div class="card-body bg-light">
            <table class="table table-bordered table-hover text-center align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Ruta</th>
                        <th>Mostrar</th>
                        <th>Orden</th>
                        <th>Ícono</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($dtAll)) { ?>
                        <?php foreach ($dtAll as $row) { ?>
                            <tr>
                                <td><?= $row['idpag']; ?></td>
                                <td><?= htmlspecialchars($row['nompag']); ?></td>
                                <td><?= htmlspecialchars($row['rutpag']); ?></td>
                                <td>
                                    <?php if ($row['pagmos'] == 1) { ?>
                                        <a href="home.php?pg=<?= $pg; ?>&ope=0&idpag=<?= $row['idpag']; ?>" class="btn btn-sm btn-outline-dark" title="Ocultar">
                                            <i class="fa fa-eye"></i>
                                        </a>
                                    <?php } else { ?>
                                        <a href="home.php?pg=<?= $pg; ?>&ope=1&idpag=<?= $row['idpag']; ?>" class="btn btn-sm btn-outline-secondary" title="Mostrar">
                                            <i class="fa fa-eye-slash"></i>
                                        </a>
                                    <?php } ?>
                                </td>
                                <td><?= $row['pagord']; ?></td>
                                <td><i class="<?= htmlspecialchars($row['icopag']); ?>"></i></td>
                                <td>
                                    <a href="home.php?pg=<?= $pg; ?>&ope=eDi&idpag=<?= $row['idpag']; ?>" class="btn btn-sm btn-outline-dark" title="Editar">
                                        <i class="fa fa-edit"></i>
                                    </a>
                                    <a href="home.php?pg=<?= $pg; ?>&ope=eLi&idpag=<?= $row['idpag']; ?>" class="btn btn-sm btn-outline-danger" title="Eliminar" onclick="return confirm('¿Eliminar esta página?');">
                                        <i class="fa fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php } ?>
                    <?php } else { ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted">No hay páginas registradas.</td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>