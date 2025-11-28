<?php
require_once("conexion.php"); 

class Musu {

    // Atributos según BD
    private $idusu;
    private $actusu;
    private $ndusu;
    private $nomusu;
    private $apeusu;
    private $telusu;
    private $corusu;
    private $conusu;
    private $idubi;
    private $idper;

    // ==== GETTERS ====
    function getIdusu(){ return $this->idusu; }
    function getActusu(){ return $this->actusu; }
    function getNdusu(){ return $this->ndusu; }
    function getNomusu(){ return $this->nomusu; }
    function getApeusu(){ return $this->apeusu; }
    function getTelusu(){ return $this->telusu; }
    function getCorusu(){ return $this->corusu; }
    function getConusu(){ return $this->conusu; }
    function getIdubi(){ return $this->idubi; }
    function getIdper(){ return $this->idper; }

    // ==== SETTERS ====
    function setIdusu($idusu){ $this->idusu = $idusu; }
    function setActusu($actusu){ $this->actusu = $actusu; }
    function setNdusu($ndusu){ $this->ndusu = $ndusu; }
    function setNomusu($nomusu){ $this->nomusu = $nomusu; }
    function setApeusu($apeusu){ $this->apeusu = $apeusu; }
    function setTelusu($telusu){ $this->telusu = $telusu; }
    function setCorusu($corusu){ $this->corusu = $corusu; }
    function setConusu($conusu){ $this->conusu = $conusu; }
    function setIdubi($idubi){ $this->idubi = $idubi; }
    function setIdper($idper){ $this->idper = $idper; }

    // ==== LISTAR TODOS ====
    public function getAll(){
        try{
            $sql = "SELECT u.*, p.nomper
                    FROM usuario u
                    INNER JOIN perfil p ON u.idper = p.idper
                    ORDER BY u.idusu ASC";
            
            $modelo = new conexion();
            $conexion = $modelo->get_conexion();
            $res = $conexion->prepare($sql);
            $res->execute();
            return $res->fetchAll(PDO::FETCH_ASSOC);

        }catch(Exception $e){
            men($e);
        }
    }

    // ==== OBTENER UNO ====
    public function getOne(){
        try{
            $sql = "SELECT idusu, actusu, ndusu, nomusu, apeusu, telusu, corusu, conusu, idubi, idper 
                    FROM usuario 
                    WHERE idusu = :idusu";

            $modelo = new conexion();
            $conexion = $modelo->get_conexion();

            $res = $conexion->prepare($sql);
            $idusu = $this->getIdusu();
            $res->bindParam(":idusu", $idusu);
            $res->execute();
            return $res->fetchAll(PDO::FETCH_ASSOC);

        }catch(Exception $e){
            men($e);
        }
    }

    // ==== INSERTAR ====
    public function save(){
        try{
            $sql = "INSERT INTO usuario 
                    (actusu, ndusu, nomusu, apeusu, telusu, corusu, conusu, idubi, idper)
                    VALUES
                    (:actusu, :ndusu, :nomusu, :apeusu, :telusu, :corusu, :conusu, :idubi, :idper)";

            $modelo = new conexion();
            $conexion = $modelo->get_conexion();
            $res = $conexion->prepare($sql);

            $conusu = sha1(md5($this->getConusu() . "#N1co26")) . "#N1c0fu3nt3s*";

            $res->bindParam(":actusu", $this->actusu);
            $res->bindParam(":ndusu",  $this->ndusu);
            $res->bindParam(":nomusu", $this->nomusu);
            $res->bindParam(":apeusu", $this->apeusu);
            $res->bindParam(":telusu", $this->telusu);
            $res->bindParam(":corusu", $this->corusu);
            $res->bindParam(":conusu", $conusu);
            $res->bindParam(":idubi",  $this->idubi);
            $res->bindParam(":idper",  $this->idper);

            $res->execute();
            men("Ins");

        }catch(Exception $e){
            men($e);
        }
    }

    // ==== ACTUALIZAR ====
    public function upd(){
        try{
            $sql = "UPDATE usuario 
                    SET actusu = :actusu,
                        ndusu  = :ndusu,
                        nomusu = :nomusu,
                        apeusu = :apeusu,
                        telusu = :telusu,
                        corusu = :corusu,
                        conusu = :conusu,
                        idubi  = :idubi,
                        idper  = :idper
                    WHERE idusu = :idusu";

            $modelo  = new conexion();
            $conexion = $modelo->get_conexion();
            $res      = $conexion->prepare($sql);

            $conusu = sha1(md5($this->getConusu() . "#N1co26")) . "#N1c0fu3nt3s*";

            $res->bindParam(":idusu", $this->idusu);
            $res->bindParam(":actusu", $this->actusu);
            $res->bindParam(":ndusu",  $this->ndusu);
            $res->bindParam(":nomusu", $this->nomusu);
            $res->bindParam(":apeusu", $this->apeusu);
            $res->bindParam(":telusu", $this->telusu);
            $res->bindParam(":corusu", $this->corusu);
            $res->bindParam(":conusu", $conusu);
            $res->bindParam(":idubi",  $this->idubi);
            $res->bindParam(":idper",  $this->idper);

            $res->execute();
            men("upd");

        }catch(Exception $e){
            men($e);
        }
    }

    // ==== ELIMINAR ====
    public function del(){
        try{
            $sql = "DELETE FROM usuario WHERE idusu = :idusu";

            $modelo = new conexion();
            $conexion = $modelo->get_conexion();

            $res = $conexion->prepare($sql);
            $res->bindParam(":idusu", $this->idusu);
            $res->execute();

            men("eli");

        }catch(Exception $e){
            men($e);
        }
    }

    // ==== CAMBIAR ESTADO ====
    public function updEstado($estado){
        try{
            $sql = "UPDATE usuario SET actusu = :estado WHERE idusu = :idusu";

            $modelo = new conexion();
            $conexion = $modelo->get_conexion();

            $res = $conexion->prepare($sql);
            $res->bindParam(":estado", $estado);
            $res->bindParam(":idusu", $this->idusu);
            $res->execute();

            men("upd");

        }catch(Exception $e){
            men($e);
        }
    }

    // ==== LISTAR PERFILES ====
    public function getAllPer(){
        try{
            $sql = "SELECT f.idper, f.nomper, f.pgini, g.nompag, g.icopag,
                           f.insper, f.updper, f.eliper
                    FROM perfil f
                    INNER JOIN pagina g ON f.pgini = g.idpag";

            $modelo = new conexion();
            $conexion = $modelo->get_conexion();

            $res = $conexion->prepare($sql);
            $res->execute();
            return $res->fetchAll(PDO::FETCH_ASSOC);

        }catch(Exception $e){
            men($e);
        }
    }

    public function countAll() {
        $sql = "SELECT COUNT(*) AS total FROM usuario";
        $modelo = new conexion();
        $conexion = $modelo->get_conexion();
        $result = $conexion->prepare($sql);
        $result->execute();
        $row = $result->fetch(PDO::FETCH_ASSOC);
        return $row['total'];
    }
}
?>
