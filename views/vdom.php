<?php 
require_once("controllers/cdom.php");
?>

<h1><i class="fa-solid fa-lines-leaning"></i> Dominio</h1>
<!-- Formulario -->
<div class="row">
    <form action="home.php?pg=<?= $pg ?>" method="POST">
        <div class="form-group col-md-6">
            <label for="dominio">Digite el nombre del dominio:</label>
            <input type="text" name="nomdom" id="dominio" class="form-control"
                value="<?= isset($datOne[0]['nomdom']) ? htmlspecialchars($datOne[0]['nomdom']) : ''; ?>" required>
        </div>
        <div class="form-group col-md-6 mt-3">
            <input type="submit" value="<?= isset($datOne) && $datOne ? 'Actualizar Dominio' : 'Crear Dominio'; ?>"
                class="btn btn-base">
            <input type="hidden" name="iddom" value="<?= isset($datOne[0]['iddom']) ? $datOne[0]['iddom'] : ''; ?>">
            <input type="hidden" name="ope" value="save">
        </div>
    </form>
</div>

<!-- Tabla -->
<div class="table-responsive">
    <table class="table table-striped table-bordered table-hover mt-4" id="example">
        <thead class="thead-dark">
            <tr>
                <th>No.</th>
                <th>Nombre del Dominio</th>
                <th style="text-align:center;">Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($datAll)) {
                foreach ($datAll as $dt) { ?>
                    <tr>
                        <td><?= $dt['iddom']; ?></td>
                        <td><?= htmlspecialchars($dt['nomdom']); ?></td>
                        <td style="text-align:center;">
                            <a href="home.php?pg=<?= $pg; ?>&iddom=<?= $dt['iddom']; ?>&ope=edi" title="Editar">
                                <i class="fa-solid fa-pen-to-square fa-2x text-primary"></i>
                            </a>
                            &nbsp;
                            <a href="home.php?pg=<?= $pg; ?>&iddom=<?= $dt['iddom']; ?>&ope=del" title="Eliminar"
                                onclick="return confirm('¿Estás seguro de eliminar este registro?');">
                                <i class="fa-solid fa-trash fa-2x text-danger"></i>
                            </a>
                        </td>
                    </tr>
                <?php }
            } else { ?>
                <tr>
                    <td colspan="3" class="text-center">No hay dominios registrados.</td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

<!-- SweetAlert (para mostrar mensajes) -->
<?php if (isset($_SESSION['msg'])): ?>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        Swal.fire({
            icon: "success",
            title: "<?= $_SESSION['msg']; ?>",
            showConfirmButton: false,
            timer: 2000
        });
    </script>
    <?php unset($_SESSION['msg']); endif; ?>