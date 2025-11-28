<?php 
    require_once('models/seg.php');
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>...:: Mentes Sanas ::...</title>

	<link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="css/all.min.css">

    <script src="js/jquery-3.7.1.js"></script>
    <script src="js/bootstrap.bundle.min.js"></script>
    <script src="js/dataTables.js"></script>
    <script src="js/dataTables.bootstrap5.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.0/css/all.min.css" integrity="sha512-DxV+EoADOkOygM4IR9yXP8Sb2qwgidEmeqAEmDKIOfPRQZOWbXCzLC6vjbZyy0vPisbH2SyW27+ddLVCN+OMzQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
     <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="css/dataTables.bootstrap5.css">
    <link rel="stylesheet" type="text/css" href="css/menu.css">
    <link rel="stylesheet" type="text/css" href="css/style.css">

</head>
<body>
	<header>
        <?php include("views/cabecera.php"); ?>
	</header>
    <section>
        <?php  
            $pg = isset($_REQUEST['pg']) ? $_REQUEST['pg']:NULL;
            require_once('models/conexion.php'); 
            require_once('views/vpf.php'); 
            require_once('controllers/misfun.php');
            require_once('views/vmenu.php'); 
        ?>
    </section>
	<section>
		<div id="menu"></div>
        <?php 
        if(!$pg) $pg="126";
            if($pg== 126)
                require_once('views/vdash.php');
            elseif($pg== 127)
                require_once('views/vusu.php');
            elseif($pg== 128)
                require_once('views/vper.php');
            elseif($pg== 129)
                require_once('views/vpag.php');
            elseif($pg== 130)
                require_once('views/vubi.php');
            elseif($pg== 131)
                require_once('views/vdirect.php');
            elseif($pg== 132)
                require_once('views/vcofi.php');
            elseif($pg== 133)
                require_once('views/varch.php');
            elseif($pg== 134)
                require_once('views/vdom.php');
            elseif($pg== 135)
                require_once('views/vfor.php');
            elseif($pg== 136)
                require_once('views/vval.php');
            elseif($pg== 137)
                require_once('views/vpub.php');
            else
                echo "<h3>Pagina no disponible</h3>";
        ?>
	</section>
	<footer>
		<?php include("views/pie.php"); ?>
	</footer>
</div>

<script src="js/foro.js"></script>
<script src="js/java.js"></script>
<script src="js/code.js"></script>
<script src="js/ubi.js"></script>
<script>
document.getElementById("menuToggle").onclick = function() {
    document.getElementById("navbar").classList.toggle("active");
};
</script>


</body>
</html>
