<?php
class Mpub {

    // ==============================
    // ATRIBUTOS
    // ==============================
    private $idpub;
    private $nompub;
    private $fecpub;
    private $descpub;
    private $actpub;

    // ==============================
    // MÉTODOS GET
    // ==============================
    public function getIdpub() { return $this->idpub; }
    public function getNompub() { return $this->nompub; }
    public function getFecpub() { return $this->fecpub; }
    public function getDescpub() { return $this->descpub; }
    public function getActpub() { return $this->actpub; }

    // ==============================
    // MÉTODOS SET
    // ==============================
    public function setIdpub($idpub) { $this->idpub = $idpub; }
    public function setNompub($nompub) { $this->nompub = $nompub; }
    public function setFecpub($fecpub) { $this->fecpub = $fecpub; }
    public function setDescpub($descpub) { $this->descpub = $descpub; }
    public function setActpub($actpub) { $this->actpub = $actpub; }

    // ==============================
    // LISTAR TODAS LAS PUBLICACIONES
    // ==============================
    public function getAll() {
        try {
            $sql = "SELECT idpub, nompub, fecpub, descpub, actpub FROM publicacion";
            $conexion = new Conexion();
            $modelo = $conexion->get_conexion();
            $result = $modelo->prepare($sql);
            $result->execute();
            return $result->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            men("Error al obtener publicaciones: " . $e->getMessage());
        }
    }

    // ==============================
    // CONSULTAR UNA PUBLICACIÓN
    // ==============================
    public function getOne() {
        try {
            $sql = "SELECT idpub, nompub, fecpub, descpub, actpub 
                    FROM publicacion 
                    WHERE idpub = :idpub";
            $conexion = new Conexion();
            $modelo = $conexion->get_conexion();
            $result = $modelo->prepare($sql);
            $result->bindParam(':idpub', $this->idpub, PDO::PARAM_INT);
            $result->execute();
            return $result->fetch(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            men("Error al consultar la publicación: " . $e->getMessage());
        }
    }

    // ==============================
    // GUARDAR UNA NUEVA PUBLICACIÓN
    // ==============================
    public function save() {
        try {
            $sql = "INSERT INTO publicacion (nompub, fecpub, descpub, actpub) 
                    VALUES (:nompub, :fecpub, :descpub, :actpub)";
            $conexion = new Conexion();
            $modelo = $conexion->get_conexion();
            $result = $modelo->prepare($sql);

            $nompub = $this->getNompub();
            $fecpub = $this->getFecpub();
            $descpub = $this->getDescpub();
            $actpub = $this->getActpub();

            $result->bindParam(':nompub', $nompub);
            $result->bindParam(':fecpub', $fecpub);
            $result->bindParam(':descpub', $descpub);
            $result->bindParam(':actpub', $actpub, PDO::PARAM_INT);

            $result->execute();
            men("Publicación registrada correctamente.");
            return $modelo->lastInsertId();

        } catch (Exception $e) {
            men("Error al guardar publicación: " . $e->getMessage());
        }
    }

    // ==============================
    // EDITAR UNA PUBLICACIÓN
    // ==============================
public function edit(){
    try {
        $sql = "UPDATE publicacion SET nompub=:nompub, fecpub=:fecpub, descpub=:descpub, actpub=:actpub WHERE idpub=:idpub";
        $conexion = new Conexion();
        $modelo = $conexion->get_conexion();
        $result = $modelo->prepare($sql);
        $idpub = $this->getIdpub();
        $nompub = $this->getNompub();
        $fecpub = $this->getFecpub();
        $descpub = $this->getDescpub();
        $actpub = $this->getActpub();
        $result->bindParam(':idpub', $idpub);
        $result->bindParam(':nompub', $nompub);
        $result->bindParam(':fecpub', $fecpub);
        $result->bindParam(':descpub', $descpub);
        $result->bindParam(':actpub', $actpub);
        $result->execute();
    } catch (Exception $e) {
        men($e);
    }
}


    // ==============================
    // ELIMINAR PUBLICACIÓN
    // ==============================
    public function delete() {
        try {
            $sql = "DELETE FROM publicacion WHERE idpub = :idpub";
            $conexion = new Conexion();
            $modelo = $conexion->get_conexion();
            $result = $modelo->prepare($sql);
            $idpub = $this->getIdpub();
            $result->bindParam(':idpub', $idpub, PDO::PARAM_INT);
            $result->execute();
            men("Publicación eliminada correctamente.");
        } catch (Exception $e) {
            men("Error al eliminar publicación: " . $e->getMessage());
        }
    }

    // ==============================
    // CONTAR TODAS LAS PUBLICACIONES
    // ==============================
    public function countAll() {
        try {
            $sql = "SELECT COUNT(*) AS total FROM publicacion";
            $conexion = new Conexion();
            $modelo = $conexion->get_conexion();
            $result = $modelo->prepare($sql);
            $result->execute();
            $row = $result->fetch(PDO::FETCH_ASSOC);
            return $row['total'];
        } catch (Exception $e) {
            men("Error al contar publicaciones: " . $e->getMessage());
            return 0;
        }
    }

    // ==============================
    // OBTENER LAS ÚLTIMAS PUBLICACIONES
    // ==============================
    public function getLast($limit) {
        try {
            $sql = "SELECT idpub, nompub, fecpub, descpub 
                    FROM publicacion 
                    ORDER BY idpub DESC 
                    LIMIT :limit";
            $conexion = new Conexion();
            $modelo = $conexion->get_conexion();
            $result = $modelo->prepare($sql);
            $result->bindParam(':limit', $limit, PDO::PARAM_INT);
            $result->execute();
            return $result->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            men("Error al obtener publicaciones recientes: " . $e->getMessage());
            return [];
        }
    }

}
?> 