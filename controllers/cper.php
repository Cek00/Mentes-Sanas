<?php
require_once("models/mper.php");
require_once("models/mpag.php");

$mper = new Mper();
$mpag = new Mpag();

// --- Variables recibidas ---
$idper  = $_REQUEST['idper']  ?? null;
$nomper = $_POST['nomper']    ?? null;
$pgini  = $_POST['pgini']     ?? null;

$insper = $_REQUEST['insper'] ?? null;
$updper = $_REQUEST['updper'] ?? null;
$eliper = $_REQUEST['eliper'] ?? null;

$ope    = $_REQUEST['ope']    ?? null;

$dtOne = null;

// --- Asignación de ID ---
$mper->setIdper($idper);

// ===================================================
//  OPERACIONES CRUD PERFIL
// ===================================================
if ($ope === "save") {
    $mper->setNomper($nomper);
    $mper->setPgini($pgini);
    $mper->setInsper($insper);
    $mper->setUpdper($updper);
    $mper->setEliper($eliper);

    $idper ? $mper->upd() : $mper->save();
}

elseif ($ope === "act") {
    if ($insper)      $mper->setInsper($insper);
    elseif ($updper)  $mper->setUpdper($updper);
    elseif ($eliper)  $mper->setEliper($eliper);

    $mper->updMos();
}

elseif ($ope === "eli" && $idper) {
    $mper->del();
}

elseif ($ope === "edi" && $idper) {
    $dtOne = $mper->getOne();
}

// ===================================================
//    GUARDAR RELACIÓN PERFIL × PÁGINA (perxpag)
// ===================================================
elseif ($ope === "savePerxPag" && $idper) {

    // 1. Establecer idper para el modelo
    $mper->setIdper($idper);

    // 2. Borrar relaciones existentes
    $mper->delPxP();

    // 3. Insertar nuevas relaciones
    if (!empty($_POST['idpag'])) {
        foreach ($_POST['idpag'] as $idpag) {
            $mper->setIdpag($idpag);
            $mper->savePxP();
        }
    }

    men("Páginas actualizadas");
}


// ===================================================
//  DATOS PARA VISTAS
// ===================================================

// Todas las páginas del sistema
$dtPag = $mpag->getAll();

// Todos los perfiles
$dtAll = $mper->getAll();

// Páginas asignadas por perfil (en edición del modal)
$dtPerxPag = $idper ? $mper->getPerxPagByIdPer($idper) : [];

?>
