<?php
include("models/mcom.php");
$model = new Mcom();

$idcom = $_REQUEST['idcom'] ?? NULL;
$idfor = $_REQUEST['idfor'] ?? NULL;
$idusu = $_POST['idusu'] ?? NULL;
$texto = $_POST['texto'] ?? NULL;
$ope   = $_REQUEST['ope'] ?? NULL;

$model->setIdcom($idcom);
$model->setIdfor($idfor);
$model->setIdusu($idusu);
$model->setTexto($texto);

// ✅ Guardar comentario vía AJAX
if ($ope == "saveAjax") {
    $model->save();
    echo json_encode(["ok" => true]);
    exit;
}

// ✅ Obtener comentarios de un foro
if ($ope == "getByForo" && $idfor) {
    $data = $model->getByForo();
    echo json_encode($data);
    exit;
}
