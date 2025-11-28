<?php
// Incluimos el controlador que gestiona las operaciones
require_once("controllers/cval.php");
tit("Valor");
?>

<!-- Formulario para crear o editar -->
<?php if($_SESSION['insper']==1){ ?>
    <div class="row">
        <form action="home.php?pg=<?= $pg ?>" method="POST">

            <!-- Nombre del valor -->
            <div class="form-group col-md-6">
                <label for="nomval">Nombre del Valor:</label>
                <input type="text" name="nomval" id="nomval" class="form-control"
                    value="<?= htmlspecialchars($datOne['nomval'] ?? '') ?>" required>
            </div>

            <!-- Dominio -->
            <div class="form-group col-md-6">
                <label for="iddom">Dominio:</label>
                <select name="iddom" id="iddom" class="form-select" required>
                    <option value="">Seleccione un dominio</option>

                    <?php foreach ($datDom as $ddo): ?>
                        <option value="<?= $ddo['iddom']; ?>"
                            <?= (!empty($datOne['iddom']) && $ddo['iddom'] == $datOne['iddom']) ? 'selected' : ''; ?>>
                            <?= htmlspecialchars($ddo['nomdom']); ?>
                        </option>
                    <?php endforeach; ?>

                </select>
            </div>

            <!-- Botones -->
            <div class="form-group col-md-6">
                    <input type="hidden" name="idval" value="<?= $datOne['idval'] ?? ''; ?>">
                    <input type="hidden" name="ope" value="save">
                    <br>
                    <input type="submit" value="Guardar" class="btn btn-base">
                </div>

        </form>
    </div>
<?php } ?>

<!-- Tabla -->
<div class="table-responsive">
    <table class="table table-striped table-bordered table-hover mt-4 custom-datatable" id="example">
        <thead class="thead-dark">
            <tr>
                <th>No.</th>
                <th>Nombre del Valor</th>
                <th>Dominio</th>
                <th style="text-align:center;">Acciones</th>
            </tr>
        </thead>

        <tbody>
            <?php if (!empty($datAll)): ?>
                <?php foreach ($datAll as $dt): ?>
                    <tr>
                        <td><?= $dt['idval']; ?></td>
                        <td><?= htmlspecialchars($dt['nomval']); ?></td>
                        <td><?= htmlspecialchars($dt['nomdom']); ?></td>

                        <td style="text-align:center;">
                            <!-- Editar -->
                            <a href="home.php?pg=<?= $pg; ?>&idval=<?= $dt['idval']; ?>&ope=edi" title="Editar">
                                <i class="fa-solid fa-pen-to-square fa-2x text-primary"></i>
                            </a>

                            &nbsp;

                            <!-- Eliminar -->
                            <a href="home.php?pg=<?= $pg; ?>&idval=<?= $dt['idval']; ?>&ope=del"
                            title="Eliminar"
                            onclick="return confirm('¿Desea eliminar este valor?');">
                                <i class="fa-solid fa-trash fa-2x text-danger"></i>
                            </a>
                        </td>

                    </tr>
                <?php endforeach; ?>

            <?php else: ?>
                <tr>
                    <td colspan="4" class="text-center">No hay valores registrados.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>