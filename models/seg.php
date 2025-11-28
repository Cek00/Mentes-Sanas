<?php 
session_start();
$aut = isset($_SESSION['aut']) ? $_SESSION['aut']: NULL;
if ($aut != "Gf54T7&=lq@"){
    session_destroy();
    header("Location: index.php");
    exit();
}
?>