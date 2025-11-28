<?php
require_once("models/mfor.php");

$mfor = new Mfor();

// ====== VARIABLES DE ENTRADA ======
$idfor   = isset($_REQUEST['idfor']) ? $_REQUEST['idfor'] : NULL;
$nomfor  = isset($_POST['nomfor']) ? $_POST['nomfor'] : NULL;
$tipfor  = isset($_POST['tipfor']) ? $_POST['tipfor'] : NULL;
$arcfor  = isset($_POST['arcfor']) ? $_POST['arcfor'] : NULL;

$ope     = isset($_REQUEST['ope']) ? $_REQUEST['ope'] : NULL;

// Evitar errores en la vista
$datOne = [[]];

// Asignar ID al modelo
$mfor->setIdfor($idfor);

// ====== OPERACIONES CRUD ======
if ($ope == "save") {
    $mfor->setNomfor($nomfor);
    $mfor->setTipfor($tipfor);
    $mfor->setArcfor($arcfor);

    if (!$idfor) {
        // Insertar nuevo foro
        $mfor->save();
    } else {
        // Actualizar foro existente
        $mfor->edit();
    }
}

if ($ope == "eli" && $idfor) {
    $mfor->del();
}

if ($ope == "edi" && $idfor) {
    $datOne = $mfor->getOne();
    if (!$datOne) $datOne = [[]]; // Evita error en la vista si no hay datos
}

// ====== LISTAR TODOS LOS REGISTROS ======
$datAll = $mfor->getAll();
?>
