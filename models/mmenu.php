<?php 
class Mmenu{
    public function menu($idper) {
        $sql = "SELECT g.idpag, g.nompag, g.rutpag, g.pagmos, g.icopag FROM pagina AS g INNER JOIN perxpag AS pp ON g.idpag = pp.idpag WHERE g.pagmos = 1 AND pp.idper = :idper";
        $modelo = new Conexion();
        $conexion = $modelo->get_conexion();
        $res = $conexion->prepare($sql);
        $res->bindParam(':idper', $idper);
        $res->execute();
        return $res->fetchAll(PDO::FETCH_ASSOC);
    }
    public function valpg($idper, $idpag) {
        $sql = "SELECT g.idpag, g.nompag, g.rutpag, g.pagmos, g.icopag FROM pagina AS g INNER JOIN perxpag AS pp ON g.idpag = pp.idpag WHERE pp.idper = :idper AND g.idpag = :idpag";
        $modelo = new Conexion();
        $conexion = $modelo->get_conexion();
        $res = $conexion->prepare($sql);
        $res->bindParam(':idper', $idper);
        $res->bindParam(':idpag', $idpag);
        $res->execute();
        return $res->fetchAll(PDO::FETCH_ASSOC);
    }
}

?>