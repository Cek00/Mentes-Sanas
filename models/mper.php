<?php

class Mper {

    // Atributos
    private $idper;
    private $nomper;
    private $pgini;
    private $insper;
    private $updper;
    private $eliper;

    // Para perxpag
    private $idpag;

    // Getters
    function getIdper(){ return $this->idper; }
    function getNomper(){ return $this->nomper; }
    function getPgini(){ return $this->pgini; }
    function getInsper(){ return $this->insper; }
    function getUpdper(){ return $this->updper; }
    function getEliper(){ return $this->eliper; }

    function getIdpag(){ return $this->idpag; }

    // Setters
    function setIdper($idper){ $this->idper = $idper; }
    function setNomper($nomper){ $this->nomper = $nomper; }
    function setPgini($pgini){ $this->pgini = $pgini; }
    function setInsper($insper){ $this->insper = $insper; }
    function setUpdper($updper){ $this->updper = $updper; }
    function setEliper($eliper){ $this->eliper = $eliper; }

    function setIdpag($idpag){ $this->idpag = $idpag; }

    // Listar todos
    public function getAll(){
        try{
            $sql = "SELECT f.idper, f.nomper, f.pgini, g.nompag, g.icopag, 
                           f.insper, f.updper, f.eliper 
                    FROM perfil AS f 
                    INNER JOIN pagina AS g ON f.pgini = g.idpag";
            $modelo = new conexion();
            $con = $modelo->get_conexion();
            $res = $con->prepare($sql);
            $res->execute();
            return $res->fetchAll(PDO::FETCH_ASSOC);

        }catch(Exception $e){ men($e); }
    }

    // Consultar uno
    public function getOne(){
        try{
            $sql = "SELECT f.idper, f.nomper, f.pgini, g.nompag, g.icopag,
                           f.insper, f.updper, f.eliper 
                    FROM perfil AS f
                    INNER JOIN pagina AS g ON f.pgini = g.idpag
                    WHERE f.idper = :idper";

            $modelo = new conexion();
            $con = $modelo->get_conexion();
            $res = $con->prepare($sql);

            $idper = $this->getIdper();
            $res->bindParam(":idper", $idper);

            $res->execute();
            return $res->fetchAll(PDO::FETCH_ASSOC);

        }catch(Exception $e){ men($e); }
    }

    // Contar registros dependientes
    public function getOneCon(){
        try{
            $sql = "SELECT 
                        (SELECT COUNT(idusu) FROM usuario WHERE idper=:idper) +
                        (SELECT COUNT(idpag) FROM perxpag WHERE idper=:idper) AS con";

            $modelo = new conexion();
            $con = $modelo->get_conexion();
            $res = $con->prepare($sql);

            $idper = $this->getIdper();
            $res->bindParam(":idper", $idper);

            $res->execute();
            return $res->fetchAll(PDO::FETCH_ASSOC);

        }catch(Exception $e){ men($e); }
    }

    // Insertar
    public function save(){
        try{
            $sql = "INSERT INTO perfil (nomper, pgini, insper, updper, eliper)
                    VALUES (:nomper, :pgini, :insper, :updper, :eliper)";

            $modelo = new conexion();
            $con = $modelo->get_conexion();
            $res = $con->prepare($sql);

            $res->bindParam(":nomper", $this->nomper);
            $res->bindParam(":pgini", $this->pgini);
            $res->bindParam(":insper", $this->insper);
            $res->bindParam(":updper", $this->updper);
            $res->bindParam(":eliper", $this->eliper);

            $res->execute();
            men("Ins");
        }catch(Exception $e){ men($e); }
    }

    // Eliminar
    public function del(){
        try{
            $sql = "DELETE FROM perfil WHERE idper = :idper";
            $modelo = new conexion();
            $con = $modelo->get_conexion();
            $res = $con->prepare($sql);

            $idper = $this->getIdper();
            $res->bindParam(":idper", $idper);

            $res->execute();
            men("Eli");

        }catch(Exception $e){ men($e); }
    }

    // Actualizar perfil
    public function upd(){
        try{
            $sql = "UPDATE perfil 
                    SET nomper=:nomper, pgini=:pgini, insper=:insper,
                        updper=:updper, eliper=:eliper
                    WHERE idper=:idper";

            $modelo = new conexion();
            $con = $modelo->get_conexion();
            $res = $con->prepare($sql);

            $res->bindParam(":idper",  $this->idper);
            $res->bindParam(":nomper", $this->nomper);
            $res->bindParam(":pgini",  $this->pgini);
            $res->bindParam(":insper", $this->insper);
            $res->bindParam(":updper", $this->updper);
            $res->bindParam(":eliper", $this->eliper);

            $res->execute();
            men("Upd");

        }catch(Exception $e){ men($e); }
    }

    // Actualización rápida (ins/upd/eli)
    public function updMos(){
        try{

            $sql = "UPDATE perfil SET ";
            $valor = null;

            if($this->insper !== null){
                $sql .= "insper=:val";
                $valor = $this->insper;
            }
            else if($this->updper !== null){
                $sql .= "updper=:val";
                $valor = $this->updper;
            }
            else if($this->eliper !== null){
                $sql .= "eliper=:val";
                $valor = $this->eliper;
            }

            $sql .= " WHERE idper=:idper";

            $modelo = new conexion();
            $con = $modelo->get_conexion();
            $res = $con->prepare($sql);

            $res->bindParam(":val", $valor);
            $res->bindParam(":idper", $this->idper);

            $res->execute();
            men("upd");

        }catch(Exception $e){ men($e); }
    }


    //  RELACIÓN PERFIL × PÁGINA (perxpag)

    // Obtener páginas asignadas al perfil
    public function getPxP(){
        try{
            $sql = "SELECT idpag FROM perxpag WHERE idper = :idper";

            $modelo = new conexion();
            $con = $modelo->get_conexion();
            $res = $con->prepare($sql);

            $idper = $this->getIdper();
            $res->bindParam(":idper", $idper);

            $res->execute();
            return $res->fetchAll(PDO::FETCH_ASSOC);

        }catch(Exception $e){ men($e); }
    }

    // Eliminar todas las páginas del perfil
    public function delPxP(){
        try{
            $sql = "DELETE FROM perxpag WHERE idper = :idper";

            $modelo = new conexion();
            $con = $modelo->get_conexion();
            $res = $con->prepare($sql);

            $idper = $this->getIdper();
            $res->bindParam(":idper", $idper);

            $res->execute();

        }catch(Exception $e){ men($e); }
    }

    // Insertar relación perfil–página
    public function savePxP(){
        try{
            $sql = "INSERT INTO perxpag (idper, idpag) VALUES (:idper, :idpag)";

            $modelo = new conexion();
            $con = $modelo->get_conexion();
            $res = $con->prepare($sql);

            $res->bindParam(":idper", $this->idper);
            $res->bindParam(":idpag", $this->idpag);

            $res->execute();

        }catch(Exception $e){ men($e); }
    }

    public function getPerxPagByIdPer($idper) {
    try {
        $sql = "SELECT idpag FROM perxpag WHERE idper = :idper";
        $modelo = new conexion();
        $conexion = $modelo->get_conexion();
        $res = $conexion->prepare($sql);
        $res->bindParam(":idper", $idper);
        $res->execute();
        return $res->fetchAll(PDO::FETCH_COLUMN);
    } catch (Exception $e) {
        men($e);
    }
}

}
?>
