<?php
class Mdom {
    // Atributos
    private $iddom;
    private $nomdom;

    // Getters
    function getIddom() { return $this->iddom; }
    function getNomdom() { return $this->nomdom; }

    // Setters
    function setIddom($iddom) { $this->iddom = $iddom; }
    function setNomdom($nomdom) { $this->nomdom = $nomdom; }

    // Listar todos los dominios
    public function getAll() {
        try {
            $sql = "SELECT iddom, nomdom FROM dominio ORDER BY iddom ASC";
            $modelo = new Conexion();
            $conexion = $modelo->get_conexion();
            $res = $conexion->prepare($sql);
            $res->execute();
            return $res->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            men("Error: " . $e->getMessage());
        }
    }

    // Consultar un dominio específico
    public function getOne() {
        try {
            $sql = "SELECT iddom, nomdom FROM dominio WHERE iddom=:iddom";
            $modelo = new Conexion();
            $conexion = $modelo->get_conexion();
            $res = $conexion->prepare($sql);
            $iddom = $this->getIddom();
            $res->bindParam(':iddom', $iddom, PDO::PARAM_INT);
            $res->execute();
            return $res->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            men("Error: " . $e->getMessage());
        }
    }

    // Guardar nuevo dominio
    public function save() {
        try {
            $nomdom = trim($this->getNomdom());
            if (empty($nomdom)) {
                men("El nombre del dominio no puede estar vacío.");
                return;
            }

            $sql = "INSERT INTO dominio (nomdom) VALUES (:nomdom)";
            $modelo = new Conexion();
            $conexion = $modelo->get_conexion();
            $res = $conexion->prepare($sql);
            $res->bindParam(':nomdom', $nomdom);
            $res->execute();
            men("Ins"); // Mensaje de exito
        } catch (Exception $e) {
            men("Error: " . $e->getMessage());
        }
    }

    // Editar dominio existente
    public function edit() {
        try {
            $sql = "UPDATE dominio SET nomdom=:nomdom WHERE iddom=:iddom";
            $modelo = new Conexion();
            $conexion = $modelo->get_conexion();
            $res = $conexion->prepare($sql);
            $iddom = $this->getIddom();
            $nomdom = $this->getNomdom();
            $res->bindParam(':iddom', $iddom, PDO::PARAM_INT);
            $res->bindParam(':nomdom', $nomdom);
            $res->execute();
            men("Upd"); // Mensaje de exito
        } catch (Exception $e) {
            men("Error: " . $e->getMessage());
        }
    }

    // Eliminar dominio
    public function del() {
        try {
            $sql = "DELETE FROM dominio WHERE iddom=:iddom";
            $modelo = new Conexion();
            $conexion = $modelo->get_conexion();
            $res = $conexion->prepare($sql);
            $iddom = $this->getIddom();
            $res->bindParam(':iddom', $iddom, PDO::PARAM_INT);
            $res->execute();
            men("eLi"); // Mensaje de exito
        } catch (Exception $e) {
            men("Error: " . $e->getMessage());
        }
    }
}
?>