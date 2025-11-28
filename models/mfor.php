<?php
class Mfor {

    private $idfor;
    private $nomfor;
    private $tipfor;
    private $arcfor;

    // ====== GETTERS ======
    function getIdfor() {
        return $this->idfor;
    }
    function getNomfor() {
        return $this->nomfor;
    }
    function getTipfor() {
        return $this->tipfor;
    }
    function getArcfor() {
        return $this->arcfor;
    }

    // ====== SETTERS ======
    function setIdfor($idfor) {
        $this->idfor = $idfor;
    }
    function setNomfor($nomfor) {
        $this->nomfor = $nomfor;
    }
    function setTipfor($tipfor) {
        $this->tipfor = $tipfor;
    }
    function setArcfor($arcfor) {
        $this->arcfor = $arcfor;
    }

    // ====== MÉTODOS CRUD ======

    // Obtener todos los registros
    public function getAll() {
        try {
            $sql = "SELECT * FROM foro ORDER BY idfor DESC";
            $modelo = new conexion();
            $conexion = $modelo->get_conexion();
            $stmt = $conexion->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            echo "Error en getAll(): " . $e->getMessage();
            men($e);
        }
    }

    // Obtener un registro por ID
    public function getOne() {
        try {
            $sql = "SELECT * FROM foro WHERE idfor = :idfor";
            $modelo = new conexion();
            $conexion = $modelo->get_conexion();
            $stmt = $conexion->prepare($sql);
            $stmt->bindParam(':idfor', $this->idfor);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            echo "Error en getOne(): " . $e->getMessage();
            men($e);
        }
    }

    // Guardar un nuevo registro
    public function save() {
        try {
            $sql = "INSERT INTO foro (nomfor, tipfor, arcfor)
                    VALUES (:nomfor, :tipfor, :arcfor)";
            $modelo = new conexion();
            $conexion = $modelo->get_conexion();
            $stmt = $conexion->prepare($sql);
            $stmt->bindParam(':nomfor', $this->nomfor);
            $stmt->bindParam(':tipfor', $this->tipfor);
            $stmt->bindParam(':arcfor', $this->arcfor);
            $stmt->execute();
            men('Ins');
        } catch (Exception $e) {
            echo "Error en save(): " . $e->getMessage();
            men($e);
        }
    }

    // Editar un registro
    public function edit() {
        try {
            $sql = "UPDATE foro 
                    SET nomfor = :nomfor, tipfor = :tipfor, arcfor = :arcfor
                    WHERE idfor = :idfor";
            $modelo = new conexion();
            $conexion = $modelo->get_conexion();
            $stmt = $conexion->prepare($sql);
            $stmt->bindParam(':nomfor', $this->nomfor);
            $stmt->bindParam(':tipfor', $this->tipfor);
            $stmt->bindParam(':arcfor', $this->arcfor);
            $stmt->bindParam(':idfor', $this->idfor);
            $stmt->execute();
            men('Upd');
        } catch (Exception $e) {
            echo "Error en edit(): " . $e->getMessage();
            men($e);
        }
    }

    // Eliminar un registro
    public function del() {
        try {
            $sql = "DELETE FROM foro WHERE idfor = :idfor";
            $modelo = new conexion();
            $conexion = $modelo->get_conexion();
            $stmt = $conexion->prepare($sql);
            $stmt->bindParam(':idfor', $this->idfor);
            $stmt->execute();
            men('Eli');
        } catch (Exception $e) {
            echo "Error en del(): " . $e->getMessage();
            men($e);
        }
    }

    public function countAll() {
        try {
            $sql = "SELECT COUNT(*) AS total FROM foro";
            $modelo = new conexion();
            $conexion = $modelo->get_conexion();
            $stmt = $conexion->prepare($sql);
            $stmt->execute();
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            return $row['total'];
        } catch (Exception $e) {
            men("Error al contar foros: " . $e->getMessage());
            return 0;
        }
    }
}
?>
