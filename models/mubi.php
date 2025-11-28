<?php 
class MUbi {

    private $idubi; 
    private $nomubi;
    private $depubi;

    // --- Getters ---
    function getIdubi(){
        return $this->idubi;
    } 
    function getNomubi(){
        return $this->nomubi;
    }
    function getDepubi(){
        return $this->depubi;
    }

    // --- Setters ---
    function setIdubi($idubi){
        $this->idubi = $idubi;
    } 
    function setNomubi($nomubi){
        $this->nomubi = $nomubi;
    }
    function setDepubi($depubi){
        $this->depubi = $depubi;
    }

    // --- Obtener todos los registros ---
    public function getAll (){
        try{
            $sql = "SELECT * FROM ubicacion";
            $modelo = new conexion();
            $conexion = $modelo->get_conexion();
            $res = $conexion->prepare($sql);
            $res->execute();
            return $res->fetchAll(PDO::FETCH_ASSOC);
        } catch(Exception $e){
            echo "Error en getAll(): ".$e->getMessage();
            men($e);
        }
    }

    // --- Obtener un registro ---
    public function getOne (){
        try{
            $sql = "SELECT * FROM ubicacion WHERE idubi=:idubi";
            $modelo = new conexion();
            $conexion = $modelo->get_conexion();
            $res = $conexion->prepare($sql);
            $idubi = $this->getIdubi();
            $res->bindParam(":idubi", $idubi);
            $res->execute();
            return $res->fetchAll(PDO::FETCH_ASSOC);
        } catch(Exception $e){
            echo "Error en getOne(): ".$e->getMessage();
            men($e);
        }
    }

    // --- Guardar un nuevo registro ---
    public function SaVe(){
        try{
            $sql = "INSERT INTO ubicacion (idubi, nomubi, depubi)
                    VALUES (:idubi, :nomubi, :depubi)";
            $modelo = new conexion();
            $conexion = $modelo->get_conexion();
            $res = $conexion->prepare($sql);
            $idubi = $this->getIdubi();
            $res->bindParam(":idubi", $idubi);
            $nomubi = $this->getNomubi();
            $res->bindParam(":nomubi", $nomubi);
            $depubi = $this->getDepubi();
            $res->bindParam(":depubi", $depubi);
            $res->execute();
            men("Ins");
        } catch(Exception $e){
            echo "Error en save(): ".$e->getMessage();
            men($e);
        }
    }

    // --- Actualizar un registro ---
    public function upd(){
        try{
            $sql = "UPDATE ubicacion SET nomubi = :nomubi, depubi = :depubi WHERE idubi = :idubi";
            $modelo = new conexion();
            $conexion = $modelo->get_conexion();
            $res = $conexion->prepare($sql);
            $idubi = $this->getIdubi();
            $res->bindParam(":idubi", $idubi);
            $nomubi = $this->getNomubi();
            $res->bindParam(":nomubi", $nomubi);
            $depubi = $this->getDepubi();
            $res->bindParam(":depubi", $depubi);
            $res->execute();
            men("Upd");
        } catch(Exception $e){
            echo "Error en edit(): ".$e->getMessage();
            men($e);
        }
    }

    // --- Eliminar un registro ---
    function del(){
        try{
            $sql = "DELETE FROM ubicacion WHERE idubi = :idubi";
            $modelo = new Conexion();
            $conexion = $modelo->get_conexion();
            $res = $conexion->prepare($sql);
            $idubi = $this->getIdubi();
            $res->bindParam(':idubi', $idubi);
            $res->execute();
            men("eLi");
        } catch(Exception $e){
            echo "Error en del(): ".$e->getMessage();
            men($e);
        }
    }

    public function getDep($depubi){
		$resultado = NULL;
		$modelo = new conexion();
		$conexion = $modelo->get_conexion();
		$sql="SELECT * FROM ubicacion WHERE depubi=:depubi
			ORDER BY nomubi";
		$result = $conexion->prepare($sql);
		$result->bindParam(":depubi", $depubi);
		$result->execute();
		$resultado=$result->fetchall(PDO::FETCH_ASSOC);
		return $resultado;
	}
}
?>