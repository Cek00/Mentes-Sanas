<?php
class Mpag 
{
    //Atributos
    private $idpag;
    private $nompag;
    private $rutpag;
    private $pagmos;
    private $pagord;
    private $icopag;

    //Getters
    public function getIdpag()
    {
        return $this->idpag;
    }
    public function getNompag()
    {
        return $this->nompag;
    }
    public function getRutpag()
    {
        return $this->rutpag;
    }
    public function getPagmos()
    {
        return $this->pagmos;
    }
    public function getPagord()
    {
        return $this->pagord;
    }
    public function getIcopag()
    {
        return $this->icopag;
    }

    //Setters
    public function setIdpag($idpag)
    {
        $this->idpag = $idpag;
    }
    public function setNompag($nompag)
    {
        $this->nompag = $nompag;
    }
    public function setRutpag($rutpag)
    {
        $this->rutpag = $rutpag;
    }
    public function setPagmos($pagmos)
    {
        $this->pagmos = $pagmos;
    }
    public function setPagord($pagord)
    {
        $this->pagord = $pagord;
    }
    public function setIcopag($icopag)
    {
        $this->icopag = $icopag;
    }

    //Metodos Generales 
    public function getAll()
    {
        try {
            $sql = "SELECT * FROM pagina";
            $modelo = new Conexion();
            $conexion = $modelo->get_conexion();
            $res = $conexion->prepare($sql);
            $res->execute();
            return $res->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            men($e);
        }
    }
    public function getOne()
    {
        try {
            $sql = "SELECT * FROM pagina WHERE idpag = :idpag";
            $modelo = new Conexion();
            $conexion = $modelo->get_conexion();
            $res = $conexion->prepare($sql);
            $idpag = $this->getIdpag();
            $res->bindParam(':idpag', $idpag);
            $res->execute();
            return $res->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            men($e);
        }
    }
    public function save()
    {
        try {
            $sql = "INSERT INTO pagina (idpag, nompag, rutpag, pagmos, icopag, pagord) VALUES (:idpag, :nompag, :rutpag, :pagmos, :icopag, :pagord)";
            $modelo = new Conexion();
            $conexion = $modelo->get_conexion();
            $res = $conexion->prepare($sql);
            $idpag = $this->getIdpag();
            $res->bindParam(':idpag', $idpag);
            $nompag = $this->getNompag();
            $res->bindParam(':nompag', $nompag);
            $rutpag = $this->getRutpag();
            $res->bindParam(':rutpag', $rutpag);
            $pagmos = $this->getPagmos();
            $res->bindParam(':pagmos', $pagmos);
            $icopag = $this->getIcopag();
            $res->bindParam(':icopag', $icopag);
            $pagord = $this->getPagord();
            $res->bindParam(':pagord', $pagord);
            $res->execute();
            men("Ins");
        } catch (Exception $e) {
            men($e);
        }
    }
    public function del()
    {
        try {
            $sql = "DELETE FROM pagina WHERE idpag = :idpag";
            $modelo = new Conexion();
            $conexion = $modelo->get_conexion();
            $res = $conexion->prepare($sql);
            $idpag = $this->getIdpag();
            $res->bindParam(':idpag', $idpag);
            $res->execute();
            men("Eli");
        } catch (Exception $e) {
            men($e);
        }
    }
    public function edit()
    {
        try {
            $sql = "UPDATE pagina SET nompag = :nompag, rutpag = :rutpag, pagmos = :pagmos, icopag = :icopag, pagord = :pagord WHERE idpag = :idpag";
            $modelo = new Conexion();
            $conexion = $modelo->get_conexion();
            $res = $conexion->prepare($sql);
            $idpag = $this->getIdpag();
            $res->bindParam(':idpag', $idpag);
            $nompag = $this->getNompag();
            $res->bindParam(':nompag', $nompag);
            $rutpag = $this->getRutpag();
            $res->bindParam(':rutpag', $rutpag);
            $pagmos = $this->getPagmos();
            $res->bindParam(':pagmos', $pagmos);
            $icopag = $this->getIcopag();
            $res->bindParam(':icopag', $icopag);
            $pagord = $this->getPagord();
            $res->bindParam(':pagord', $pagord);
            $res->execute();
            men("Upd");
        } catch (Exception $e) {
             men($e);
        }
    }
    public function editMos()
    {
        try {
            $sql = "UPDATE pagina SET mospag = :mospag WHERE idpag = :idpag";
            $modelo = new Conexion();
            $conexion = $modelo->get_conexion();
            $res = $conexion->prepare($sql);
            $idpag = $this->getIdpag();
            $res->bindParam(':idpag', $idpag);
            $mospag = $this->getPagmos();
            $res->bindParam(':mospag', $mospag);
            $res->execute();
            men("uMos");
        } catch (Exception $e) {
             men($e);
        }
    }

    public function getCon()
    {
        try{
            $sql = "SELECT COUNT(idper) AS con FROM 'perxpag' WHERE idpag=:idpag";
            $modelo = new Conexion();
            $conexion = $modelo->get_conexion();
            $res = $conexion->prepare($sql);
            $idpag = $this->getIdpag();
            $res->bindParam(':idpag', $idpag);
            $res->execute();
            return $res->fetchAll(PDO::FETCH_ASSOC);
        } catch(Exception $e){
            men($e);
        }
    }
}

?>