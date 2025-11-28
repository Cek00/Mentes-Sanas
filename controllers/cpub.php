<?php
require_once("models/mpub.php");

$mpub = new Mpub();

// Captura de datos por GET o POST
$idpub   = isset($_REQUEST['idpub']) ? $_REQUEST['idpub'] : NULL;
$nompub  = isset($_POST['nompub'])   ? $_POST['nompub']   : NULL;
$fecpub  = isset($_POST['fecpub'])   ? $_POST['fecpub']   : NULL;
$descpub = isset($_POST['descpub'])  ? $_POST['descpub']  : NULL;
$actpub  = isset($_POST['actpub'])   ? $_POST['actpub']   : NULL;

// Operación solicitada (consistente con otros controladores: 'ope')
$ope = isset($_REQUEST['ope']) ? $_REQUEST['ope'] : NULL;

$datOne = NULL;
// Asignar ID para operaciones que lo requieran
$mpub->setIdpub($idpub);

// Guardar o actualizar
if ($ope == "save") {
    $mpub->setNompub($nompub);
    $mpub->setFecpub($fecpub);
    $mpub->setDescpub($descpub);
    $mpub->setActpub($actpub);

    if (!$idpub) $mpub->save();
    else $mpub->edit();
}

// Eliminar
if ($ope == "eli" && $idpub) $mpub->delete();

// Consultar uno para editar
if ($ope == "edi" && $idpub) $datOne = $mpub->getOne();

$datAll = $mpub->getAll();
