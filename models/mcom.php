<?php
class Mcom {

    private $idcom, $idusu, $texto, $idfor;

    function setIdcom($id){ $this->idcom = $id; }
    function setIdusu($id){ $this->idusu = $id; }
    function setTexto($t){ $this->texto = $t; }
    function setIdfor($f){ $this->idfor = $f; }

    // ✅ Guardar comentario
    function save() {
        include("conexion.php");
        $sql = $con->prepare("INSERT INTO comentario(idusu, texto, idfor) VALUES(?,?,?)");
        return $sql->execute([$this->idusu, $this->texto, $this->idfor]);
    }

    // ✅ Obtener comentarios por foro
    function getByForo() {
        include("conexion.php");
        $sql = $con->prepare("
            SELECT c.*, u.usuario AS autor
            FROM comentario c
            LEFT JOIN usuario u ON u.idusu = c.idusu
            WHERE c.idfor = ?
            ORDER BY c.feccom ASC
        ");
        $sql->execute([$this->idfor]);
        return $sql->fetchAll(PDO::FETCH_ASSOC);
    }
}
