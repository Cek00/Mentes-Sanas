<?php
require_once("models/mval.php");
require_once("models/mdom.php");

$mval = new Mval();
$mdom = new Mdom();

// -------------------------
// ✅ VARIABLES
// -------------------------
$idval = $_POST["idval"] ?? $_GET["idval"] ?? NULL;
$nomval = $_POST["nomval"] ?? NULL;
$iddom = $_POST["iddom"] ?? NULL;
$ope   = $_POST["ope"] ?? $_GET["ope"] ?? NULL;

// -------------------------
// ✅ ASIGNAR DATOS AL MODELO
// -------------------------
$mval->setIdval($idval);
$mval->setNomval($nomval);
$mval->setIddom($iddom);

$datOne = NULL;

// -------------------------
// ✅ OPERACIONES CRUD
// -------------------------

// ✅ Guardar / Editar
if ($ope == "save") {
    if (!empty($idval)) {
        $mval->edit();
    } else {
        $mval->save();
    }
}

// ✅ Cargar un registro para editar
elseif ($ope == "edi") {
    $datOne = $mval->getOne();
}

// ✅ Eliminar registro
elseif ($ope == "del") {
    if ($idval && is_numeric($idval)) {
        $mval->del();
    } else {
        men("ID no válido para eliminar.");
    }
}

// -------------------------
// ✅ CONSULTAS
// -------------------------
$datAll = $mval->getAll();
$datDom = $mdom->getAll(); // para el select del dominio
?>
