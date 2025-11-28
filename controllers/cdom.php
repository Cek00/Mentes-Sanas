<?php
require_once("models/mdom.php");
$mdom = new Mdom();

$iddom  = $_POST["iddom"] ?? $_GET["iddom"] ?? NULL;
$nomdom = $_POST["nomdom"] ?? NULL;
$ope    = $_GET["ope"] ?? $_POST["ope"] ?? NULL;

$mdom->setIddom($iddom);
$mdom->setNomdom($nomdom);

$datOne = NULL;

// --- Operaciones ---
if ($ope == "save") {
    if (!empty($nomdom)) {
        if ($iddom) {
            $mdom->edit();
        } else {
            $mdom->save();
        }
    } else {
        men("El campo 'nombre del dominio' no puede estar vacío.");
    }
}

if ($ope == "edi") {
    $datOne = $mdom->getOne();
}

if ($ope == "del") {
    $mdom->del();
}

// --- Consultar todos los registros ---
$datAll = $mdom->getAll();
?>