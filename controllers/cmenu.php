<?php
include ('models/mmenu.php');

$mmenu = new Mmenu();
$datm = $mmenu->menu($_SESSION['idper']);
?>