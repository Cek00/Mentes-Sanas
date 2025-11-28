<?php
class Mval
{
    // Atributos
    private $idval;
    private $nomval;
    private $iddom;
    private $conexion;

    // Constructor
    public function __construct()
    {
        $modelo = new Conexion();
        $this->conexion = $modelo->get_conexion();
    }

    // Getters
    function getIdval() { return $this->idval; }
    function getNomval() { return $this->nomval; }
    function getIddom() { return $this->iddom; }

    // Setters
    function setIdval($idval) { $this->idval = $idval; }
    function setNomval($nomval) { $this->nomval = $nomval; }
    function setIddom($iddom) { $this->iddom = $iddom; }

    // -------------------------
    // ✅ Listar todos
    // -------------------------
    public function getAll()
    {
        try {
            $sql = "SELECT v.idval, v.nomval, v.iddom, d.nomdom
                    FROM valor v
                    INNER JOIN dominio d ON v.iddom = d.iddom
                    ORDER BY v.idval ASC";

            $res = $this->conexion->prepare($sql);
            $res->execute();
            return $res->fetchAll(PDO::FETCH_ASSOC);

        } catch (Exception $e) {
            men("Error en getAll(): " . $e->getMessage());
        }
    }

    // -------------------------
    // ✅ Consultar uno
    // -------------------------
    public function getOne()
    {
        try {
            $sql = "SELECT v.idval, v.nomval, v.iddom, d.nomdom
                    FROM valor v
                    INNER JOIN dominio d ON v.iddom = d.iddom
                    WHERE v.idval = :idval";

            $res = $this->conexion->prepare($sql);
            $res->bindParam(':idval', $this->idval, PDO::PARAM_INT);
            $res->execute();
            return $res->fetch(PDO::FETCH_ASSOC);

        } catch (Exception $e) {
            men("Error al consultar valor: " . $e->getMessage());
        }
    }

    // -------------------------
    // ✅ Crear
    // -------------------------
    public function save()
    {
        try {

            if (empty(trim($this->nomval)) || empty($this->iddom)) {
                men("Todos los campos obligatorios deben estar completos.");
                return;
            }

            $sql = "INSERT INTO valor (nomval, iddom)
                    VALUES (:nomval, :iddom)";

            $res = $this->conexion->prepare($sql);
            $res->bindParam(':nomval', $this->nomval);
            $res->bindParam(':iddom', $this->iddom, PDO::PARAM_INT);
            $res->execute();

            men("Valor registrado correctamente.");

        } catch (Exception $e) {
            men("Error al guardar valor: " . $e->getMessage());
        }
    }

    // -------------------------
    // ✅ Editar
    // -------------------------
    public function edit()
    {
        try {

            $sql = "UPDATE valor 
                    SET nomval = :nomval, iddom = :iddom
                    WHERE idval = :idval";

            $res = $this->conexion->prepare($sql);
            $res->bindParam(':idval', $this->idval, PDO::PARAM_INT);
            $res->bindParam(':nomval', $this->nomval);
            $res->bindParam(':iddom', $this->iddom, PDO::PARAM_INT);
            $res->execute();

            men("Valor actualizado correctamente.");

        } catch (Exception $e) {
            men("Error al actualizar valor: " . $e->getMessage());
        }
    }

    // -------------------------
    // ✅ Eliminar
    // -------------------------
    public function del()
    {
        try {

            $sql = "DELETE FROM valor WHERE idval = :idval";
            $res = $this->conexion->prepare($sql);
            $res->bindParam(':idval', $this->idval, PDO::PARAM_INT);
            $res->execute();

            men("Valor eliminado correctamente.");

        } catch (Exception $e) {
            men("Error al eliminar valor: " . $e->getMessage());
        }
    }
}
?>
