<?php 
    include("controllers/cubi.php");
    tit("Ubicacion");
?>

<?php if($_SESSION['insper']==1){ ?>
<div>
    <form name="frm1" action="home.php?pg=<?=$pg;?>" method="POST">
        <div class="row">
            <div class="form-group col-md-6">
                <label for="depubi">Departamento</label>
                <select name="depubi" id="depubi" class="form-control"
                    data-selected="<?php if($dtOne) echo $dtOne[0]['depubi']; ?>"
                    onchange="cargarMunicipios()" required>
                    <option value="">Cargando departamentos...</option>
                </select>
            </div>

            <div class="form-group col-md-6">
                <label for="nomubi">Ciudad / Municipio</label>
                <select name="nomubi" id="nomubi" class="form-control"
                    data-selected="<?php if($dtOne) echo $dtOne[0]['nomubi']; ?>" required>
                    <option value="">Seleccione un municipio</option>
                </select>
            </div>

            <div class="form-group col-md-6">
                <input type="hidden" name="idubi" value="<?php if($dtOne) echo $dtOne[0]['idubi']; ?>">
                <input type="hidden" name="ope" value="SaVe">
                <br>
                <input type="submit" value="Guardar" class="btn btn-base">
            </div>
        </div>
    </form>
</div>
<?php } ?>

<hr><br>

<div class="table-responsive">
    <table id="example" class="table table-striped">
        <thead>
            <tr>
                <th>No.</th>
                <th>Ciudad</th>
                <th>Departamento</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            <?php if($dtAll){ foreach($dtAll as $dt){ ?>
            <tr>
                <td><?=$dt['idubi'];?></td>
                <td><?=$dt['nomubi'];?></td>
                <td><?=$dt['depubi'];?></td>
                <td style="text-align: right;">
                    <?php if($_SESSION['updper']==1){ ?>
                        <a href="home.php?pg=<?=$pg;?>&idubi=<?=$dt['idubi'];?>&ope=eDi" title="Editar">
                            <i class="fa-solid fa-pen-to-square fa-2x"></i>
                        </a>
                    <?php } ?>
                    <?php if($_SESSION['eliper']==1){ ?>
                        <a href="home.php?pg=<?=$pg;?>&idubi=<?=$dt['idubi'];?>&ope=eLi" 
                            title="Eliminar" onclick="return eliminar('ubicacion','<?=$dt['idubi'];?>','<?=$dt['nomubi'];?>');">
                            <i class="fa-solid fa-trash-can fa-2x" style="color: #f43e3e;"></i>
                        </a>
                    <?php } ?>
                </td>
            </tr>
            <?php }} ?>
        </tbody>
        <tfoot>
            <tr>
                <th>No.</th>
                <th>Ciudad</th>
                <th>Departamento</th>
                <th></th>
            </tr>
        </tfoot>
    </table>
</div>

<!-- Cargar el JS desde assets/js -->
<script src="js/ubi.js"></script>