<?php
class Mdirect {
    private $iddir;
    private $idubi;
    private $nomdir;
    private $emaildir;
    private $teldir;
    private $cordir;

    // --- Getters ---
    function getIddir() {
        return $this->iddir;
    }
    function getIdubi() {
        return $this->idubi;
    }
    function getNomdir() {
        return $this->nomdir;
    }
    function getEmaildir() {
        return $this->emaildir;
    }
    function getTeldir() {
        return $this->teldir;
    }
    function getCordir() {
        return $this->cordir;
    }

    // --- Setters ---
    function setIddir($iddir) {
        $this->iddir = $iddir;
    }
    function setIdubi($idubi) {
        $this->idubi = $idubi;
    }
    function setNomdir($nomdir) {
        $this->nomdir = $nomdir;
    }
    function setEmaildir($emaildir) {
        $this->emaildir = $emaildir;
    }
    function setTeldir($teldir) {
        $this->teldir = $teldir;
    }
    function setCordir($cordir) {
        $this->cordir = $cordir;
    }

    // --- Obtener todos los registros ---
    public function getAll() {
        try {
            $sql = "SELECT d.iddir, d.idubi, d.nomdir, d.emaildir, d.teldir, d.cordir, u.nomubi, u.depubi 
                    FROM directorio d 
                    LEFT JOIN ubicacion u ON d.idubi = u.idubi";
            $modelo = new Conexion();
            $conexion = $modelo->get_conexion();
            $res = $conexion->prepare($sql);
            $res->execute();
            return $res->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            echo "Error en getAll(): " . $e->getMessage();
            men($e);
        }
    }

    // --- Obtener un registro ---
    public function getOne() {
        try {
            $sql = "SELECT d.iddir, d.idubi, d.nomdir, d.emaildir, d.teldir, d.cordir, u.nomubi, u.depubi 
                    FROM directorio d 
                    LEFT JOIN ubicacion u ON d.idubi = u.idubi 
                    WHERE d.iddir = :iddir";
            $modelo = new Conexion();
            $conexion = $modelo->get_conexion();
            $res = $conexion->prepare($sql);
            $iddir = $this->getIddir();
            $res->bindParam(":iddir", $iddir);
            $res->execute();
            return $res->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            echo "Error en getOne(): " . $e->getMessage();
            men($e);
        }
    }

    // --- Guardar un nuevo registro ---
    public function SaVe() {
        try {
            $sql = "INSERT INTO directorio (idubi, nomdir, emaildir, teldir, cordir) 
                    VALUES (:idubi, :nomdir, :emaildir, :teldir, :cordir)";
            $modelo = new Conexion();
            $conexion = $modelo->get_conexion();
            $res = $conexion->prepare($sql);
            $idubi = $this->getIdubi();
            $res->bindParam(":idubi", $idubi);
            $nomdir = htmlspecialchars(strip_tags($this->getNomdir()));
            $res->bindParam(":nomdir", $nomdir);
            $emaildir = htmlspecialchars(strip_tags($this->getEmaildir()));
            $res->bindParam(":emaildir", $emaildir);
            $teldir = htmlspecialchars(strip_tags($this->getTeldir()));
            $res->bindParam(":teldir", $teldir);
            $cordir = htmlspecialchars(strip_tags($this->getCordir()));
            $res->bindParam(":cordir", $cordir);
            $res->execute();
            men("Ins");
        } catch (Exception $e) {
            echo "Error en save(): ".$e->getMessage();
            men($e);
        }
    }

    // --- Actualizar un registro ---
    public function upd() {
        try {
            $sql = "UPDATE directorio SET idubi = :idubi, nomdir = :nomdir, emaildir = :emaildir, 
                    teldir = :teldir, cordir = :cordir WHERE iddir = :iddir";
            $modelo = new Conexion();
            $conexion = $modelo->get_conexion();
            $res = $conexion->prepare($sql);
            $iddir = $this->getIddir();
            $res->bindParam(":iddir", $iddir);
            $idubi = $this->getIdubi();
            $res->bindParam(":idubi", $idubi);
            $nomdir = htmlspecialchars(strip_tags($this->getNomdir()));
            $res->bindParam(":nomdir", $nomdir);
            $emaildir = htmlspecialchars(strip_tags($this->getEmaildir()));
            $res->bindParam(":emaildir", $emaildir);
            $teldir = htmlspecialchars(strip_tags($this->getTeldir()));
            $res->bindParam(":teldir", $teldir);
            $cordir = htmlspecialchars(strip_tags($this->getCordir()));
            $res->bindParam(":cordir", $cordir);
            $res->execute();
            men("Upd");
        } catch (Exception $e) {
            echo "Error en edit(): " . $e->getMessage();
            men($e);
        }
    }

    // --- Eliminar un registro ---
    function del() {
        try {
            $sql = "DELETE FROM directorio WHERE iddir = :iddir";
            $modelo = new Conexion();
            $conexion = $modelo->get_conexion();
            $res = $conexion->prepare($sql);
            $iddir = $this->getIddir();
            $res->bindParam(":iddir", $iddir);
            $res->execute();
            men("eLi");
        } catch (Exception $e) {
            echo "Error en del(): " . $e->getMessage();
            men($e);
        }
    }

    // --- Obtener registros por ubicación ---
    public function getByUbi($idubi) {
        $resultado = NULL;
        $modelo = new Conexion();
        $conexion = $modelo->get_conexion();
        $sql = "SELECT d.iddir, d.idubi, d.nomdir, d.emaildir, d.teldir, d.cordir, u.nomubi, u.depubi
                FROM directorio d 
                LEFT JOIN ubicacion u ON d.idubi = u.idubi 
                WHERE d.idubi = :idubi 
                ORDER BY d.nomdir";
        $result = $conexion->prepare($sql);
        $result->bindParam(":idubi", $idubi);
        $result->execute();
        $resultado = $result->fetchAll(PDO::FETCH_ASSOC);
        return $resultado;
    }
}
?>