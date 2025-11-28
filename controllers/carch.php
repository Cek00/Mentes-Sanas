<?php
include("models/march.php");

$march = new March();

// === Variables recibidas ===
$idarc = isset($_REQUEST['idarc']) ? $_REQUEST['idarc'] : NULL;
$idval = isset($_POST['idval']) ? $_POST['idval'] : NULL;
$idpub = isset($_POST['idpub']) ? $_POST['idpub'] : NULL;
$ope   = isset($_REQUEST['ope']) ? $_REQUEST['ope'] : NULL;
$dtOne = NULL;

// === Establecer ID ===
$march->setIdarc($idarc);

// === CARGA MASIVA DE ARCHIVOS ===
if ($ope == "SaVe" && isset($_FILES['archivos'])) {
    $files = $_FILES['archivos'];
    $rutaDestino = "uploads/";

    // Crear carpeta si no existe
    if (!is_dir($rutaDestino)) {
        mkdir($rutaDestino, 0777, true);
    }

    // Recorrer archivos
    for ($i = 0; $i < count($files['name']); $i++) {
        $nombreArchivo = basename($files['name'][$i]);
        $rutaArchivo = $rutaDestino . $nombreArchivo;

        // Validar carga exitosa
        if (move_uploaded_file($files['tmp_name'][$i], $rutaArchivo)) {
            $march->setNomarc($nombreArchivo);
            $march->setUrlarchivo($rutaArchivo);
            $march->setIdval($idval);
            $march->setIdpub($idpub);
            $march->save();
        }
    }
}

// === ELIMINAR ARCHIVO ===
if ($ope == "eLi" && $idarc) {
    $march->del();
}

// === EDITAR (obtener uno) ===
if ($ope == "eDi" && $idarc) {
    $dtOne = $march->getOne();
}

// === OBTENER TODOS ===
$dtAll = $march->getAll();
?>
