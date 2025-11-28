<?php
include("models/mdirect.php");

$mdirect = new Mdirect();

$iddir = isset($_REQUEST['iddir']) ? $_REQUEST['iddir'] : NULL;
$idubi = isset($_POST['idubi']) ? $_POST['idubi'] : NULL;
$nomdir = isset($_POST['nomdir']) ? $_POST['nomdir'] : NULL;
$emaildir = isset($_POST['emaildir']) ? $_POST['emaildir'] : NULL;
$teldir = isset($_POST['teldir']) ? $_POST['teldir'] : NULL;
$cordir = isset($_POST['cordir']) ? $_POST['cordir'] : NULL;
$ope = isset($_REQUEST['ope']) ? $_REQUEST['ope'] : NULL;
$dtOne = NULL;

// Establecer el ID si existe
$mdirect->setIddir($iddir);

// Guardar o actualizar
if ($ope == "SaVe" && $nomdir) {
    $mdirect->setIdubi($idubi);
    $mdirect->setNomdir($nomdir);
    $mdirect->setEmaildir($emaildir);
    $mdirect->setTeldir($teldir);
    $mdirect->setCordir($cordir);
    $dtE = $mdirect->getOne();
    if ($dtE) {
        $mdirect->upd();
    } else {
        $mdirect->save();
    }
}

// Eliminar registro
if ($ope == "eLi" && $iddir) {
    $mdirect->del();
}

// Editar registro (mostrar en formulario)
if ($ope == "eDi" && $iddir) {
    $dtOne = $mdirect->getOne();
}

// Obtener todos los registros
$dtAll = $mdirect->getAll();

?>