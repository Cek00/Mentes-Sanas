<?php
include("models/mpag.php");

$mpag = new Mpag();

$idpag = isset($_REQUEST['idpag']) ? trim($_REQUEST['idpag']) : null;
$nompag = isset($_POST['nompag']) ? trim($_POST['nompag']) : null;
$rutpag = isset($_POST['rutpag']) ? trim($_POST['rutpag']) : null;
$pagmos = isset($_POST['pagmos']) ? trim($_POST['pagmos']) : null;
$pagord = isset($_POST['pagord']) ? trim($_POST['pagord']) : null;
$icopag = isset($_POST['icopag']) ? trim($_POST['icopag']) : null;
$ope = isset($_REQUEST['ope']) ? $_REQUEST['ope'] : null;

$dtOne = null;

// Si la operación es guardar
if ($ope === "saVe") {
    // Si viene idpag, actualizamos. Si no, insertamos.
    if (!empty($idpag)) {
        // Edit
        $mpag->setIdpag($idpag);
        $mpag->setNompag($nompag);
        $mpag->setRutpag($rutpag);
        // Asegúrate que pagmos sea 1 o 0
        $mpag->setPagmos(($pagmos === '1' ? 1 : 0));
        $mpag->setPagord($pagord);
        $mpag->setIcopag($icopag);
        $mpag->edit();
    } else {
        // Save (nuevo)
        $mpag->setNompag($nompag);
        $mpag->setRutpag($rutpag);
        $mpag->setPagmos(($pagmos === '1' ? 1 : 0));
        $mpag->setPagord($pagord);
        $mpag->setIcopag($icopag);
        $mpag->save();
    }
}

// Cambiar visibilidad por GET (1 mostrar, 0 ocultar)
if ($idpag !== null && ($ope === '1' || $ope === '0')) {
    $mpag->setIdpag($idpag);
    $mpag->setPagmos(($ope === '1') ? 1 : 0);
    $mpag->editMos();
}

// Eliminar
if ($ope === "eLi" && !empty($idpag)) {
    $mpag->setIdpag($idpag);
    $mpag->del();
}

// Editar (traer datos para formulario)
if ($ope === "eDi" && !empty($idpag)) {
    $mpag->setIdpag($idpag);
    $dtOne = $mpag->getOne();
}

$dtAll = $mpag->getAll();
?>
