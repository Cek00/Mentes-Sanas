<?php
class March {

    // ===== ATRIBUTOS =====
    private $idarc;
    private $nomarc;
    private $urlarchivo;
    private $idval;
    private $fecha_subida;
    private $idpub;

    // ===== GETTERS =====
    function getIdarc() { return $this->idarc; }
    function getNomarc() { return $this->nomarc; }
    function getUrlarchivo() { return $this->urlarchivo; }
    function getIdval() { return $this->idval; }
    function getFecha_subida() { return $this->fecha_subida; }
    function getIdpub() { return $this->idpub; }

    // ===== SETTERS =====
    function setIdarc($idarc) { $this->idarc = $idarc; }
    function setNomarc($nomarc) { $this->nomarc = $nomarc; }
    function setUrlarchivo($urlarchivo) { $this->urlarchivo = $urlarchivo; }
    function setIdval($idval) { $this->idval = $idval; }
    function setFecha_subida($fecha_subida) { $this->fecha_subida = $fecha_subida; }
    function setIdpub($idpub) { $this->idpub = $idpub; }

    // ===== CONSULTAR TODOS =====
    public function getAll() {
        try {
            $sql = "SELECT a.idarc, a.nomarc, a.urlarchivo, v.nomval AS valor, 
                           a.fecha_subida, a.idpub 
                    FROM archivo AS a
                    INNER JOIN valor AS v ON a.idval = v.idval
                    ORDER BY a.fecha_subida DESC;";
            $modelo = new conexion();
            $conexion = $modelo->get_conexion();
            $res = $conexion->prepare($sql);
            $res->execute();
            return $res->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            men($e);
            return [];
        }
    }

    // ===== CONSULTAR UNO =====
    public function getOne() {
        try {
            $sql = "SELECT a.idarc, a.nomarc, a.urlarchivo, a.idval, v.nomval AS valor, 
                           a.fecha_subida, a.idpub 
                    FROM archivo AS a
                    INNER JOIN valor AS v ON a.idval = v.idval
                    WHERE a.idarc = :idarc;";
            $modelo = new conexion();
            $conexion = $modelo->get_conexion();
            $res = $conexion->prepare($sql);
            $idarc = $this->getIdarc();
            $res->bindParam(":idarc", $idarc);
            $res->execute();
            return $res->fetch(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            men($e);
            return [];
        }
    }

    // ===== INSERTAR =====
    public function save() {
        try {
            $sql = "INSERT INTO archivo (nomarc, urlarchivo, idval, idpub)
                    VALUES (:nomarc, :urlarchivo, :idval, :idpub)";
            $modelo = new conexion();
            $conexion = $modelo->get_conexion();
            $res = $conexion->prepare($sql);

            $nomarc = $this->getNomarc();
            $urlarchivo = $this->getUrlarchivo();
            $idval = $this->getIdval();
            $idpub = $this->getIdpub();

            // Validación básica antes del insert
            if (empty($nomarc) || empty($urlarchivo) || empty($idval) || empty($idpub)) {
                throw new Exception("Campos incompletos al intentar guardar archivo.");
            }

            $res->bindParam(":nomarc", $nomarc);
            $res->bindParam(":urlarchivo", $urlarchivo);
            $res->bindParam(":idval", $idval);
            $res->bindParam(":idpub", $idpub);
            $res->execute();

            men("Ins");
            return true;
        } catch (Exception $e) {
            men($e);
            return false;
        }
    }

    // ===== ELIMINAR =====
    public function del() {
        try {
            $sql = "DELETE FROM archivo WHERE idarc = :idarc";
            $modelo = new conexion();
            $conexion = $modelo->get_conexion();
            $res = $conexion->prepare($sql);
            $idarc = $this->getIdarc();
            $res->bindParam(":idarc", $idarc);
            $res->execute();
            men("eLi");
            return true;
        } catch (Exception $e) {
            men($e);
            return false;
        }
    }

    // ===== ACTUALIZAR =====
    public function upd() {
        try {
            $sql = "UPDATE archivo 
                    SET nomarc = :nomarc, urlarchivo = :urlarchivo, idval = :idval 
                    WHERE idarc = :idarc";
            $modelo = new conexion();
            $conexion = $modelo->get_conexion();
            $res = $conexion->prepare($sql);

            $idarc = $this->getIdarc();
            $nomarc = $this->getNomarc();
            $urlarchivo = $this->getUrlarchivo();
            $idval = $this->getIdval();

            $res->bindParam(":idarc", $idarc);
            $res->bindParam(":nomarc", $nomarc);
            $res->bindParam(":urlarchivo", $urlarchivo);
            $res->bindParam(":idval", $idval);
            $res->execute();

            men("Upd");
            return true;
        } catch (Exception $e) {
            men($e);
            return false;
        }
    }

    // ===== OBTENER CATEGORÍAS PARA SELECT =====
    public function getAllDom($iddom = null) {
        try {
            $modelo = new conexion();
            $conexion = $modelo->get_conexion();

            if ($iddom === null) {
                $sqlDom = "SELECT iddom FROM dominio WHERE nomdom LIKE '%categoria%' LIMIT 1";
                $resDom = $conexion->prepare($sqlDom);
                $resDom->execute();
                $iddom = $resDom->fetchColumn();
            }

            $sql = "SELECT idval, nomval 
                    FROM valor 
                    WHERE iddom = :iddom 
                    ORDER BY nomval ASC;";
            $res = $conexion->prepare($sql);
            $res->bindParam(":iddom", $iddom);
            $res->execute();
            return $res->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            men($e);
            return [];
        }
    }
}
?>
