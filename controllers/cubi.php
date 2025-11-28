<?php
include("models/mubi.php");

$mubi = new MUbi();

$idubi   = isset($_REQUEST['idubi']) ? $_REQUEST['idubi'] : NULL;
$nomubi  = isset($_POST['nomubi']) ? $_POST['nomubi'] : NULL;
$depubi  = isset($_POST['depubi']) ? $_POST['depubi'] : NULL;
$ope     = isset($_REQUEST['ope']) ? $_REQUEST['ope'] : NULL;
$dtOne   = NULL;

// Establecer el ID si existe
$mubi->setIdubi($idubi);

// Guardar o actualizar
if ($ope == "SaVe" && $nomubi) {
    $mubi->setNomubi($nomubi);
    $mubi->setDepubi($depubi);
    $dtE = $mubi->getOne();
    if ($dtE) $mubi->upd();
    else $mubi->save();
}

// Eliminar registro
if ($ope == "eLi" && $idubi) {
    $mubi->del();
}

// Editar registro (mostrar en formulario)
if ($ope == "eDi" && $idubi) {
    $dtOne = $mubi->getOne();
}

// Obtener todos los registros
$dtAll = $mubi->getAll();
?>