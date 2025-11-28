<?php
require_once("models/musu.php"); 

// Instancia del modelo de usuario
$musu = new Musu();

// Captura de variables desde formularios o URL
$idusu  = $_REQUEST['idusu'] ?? NULL;
$actusu = $_POST['actusu'] ?? NULL;
$ndusu  = $_POST['ndusu'] ?? NULL;   // Documento según la BD
$nomusu = $_POST['nomusu'] ?? NULL;
$apeusu = $_POST['apeusu'] ?? NULL;  // Apellido según la BD
$telusu = $_POST['telusu'] ?? NULL;
$corusu = $_POST['corusu'] ?? NULL;
$conusu = $_POST['conusu'] ?? NULL;
$idubi  = $_POST['idubi'] ?? NULL;
$idper  = $_POST['idper'] ?? NULL;

$ope = $_REQUEST['ope'] ?? NULL;
$datOne = NULL;

// Asigna el ID para las operaciones
$musu->setIdusu($idusu);

// Registrar o actualizar usuario
if ($ope == "save") {

    $musu->setActusu($actusu);
    $musu->setNdusu($ndusu);
    $musu->setNomusu($nomusu);
    $musu->setApeusu($apeusu);
    $musu->setTelusu($telusu);
    $musu->setCorusu($corusu);
    $musu->setConusu($conusu);
    $musu->setIdubi($idubi);
    $musu->setIdper($idper);

    if (!$idusu) {
        $musu->save();
    } else {
        $musu->upd();
    }
}

// Eliminar usuario
if ($ope == "eli" && $idusu) {
    $musu->del();
}

// Obtener datos de un usuario para edición
if ($ope == "edi" && $idusu) {
    $datOne = $musu->getOne();
}

// Cambio de estado (activar/desactivar usuario)
if ($ope === "estado" && $idusu) {

    $estado = $_REQUEST['estado'] ?? null;

    if (is_numeric($estado)) {

        $musu->setIdusu((int)$idusu);
        $musu->updEstado((int)$estado);

        $pg_redir = $_REQUEST['pg'] ?? $pg ?? '';
        echo "<script>window.location='home.php?pg=" . urlencode($pg_redir) . "';</script>";
        exit;

    } else {
        error_log("cusu.php: estado inválido recibido: " . var_export($estado, true));
    }
}

// Consulta de todos los usuarios y perfiles
$datAll   = $musu->getAll();
$dtAllper = $musu->getAllPer();
?>
