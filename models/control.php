<?php 
    require_once('conexion.php');
    $usu = isset($_POST['usu']) ? $_POST['usu']: NULL;
    $pass = isset($_POST['pass']) ? $_POST['pass']: NULL;
    if($usu && $pass)
        validar($usu, $pass);
    else
        echo '<script>window.location="../index.php";</script>';

    function validar($usu, $con){
        $res = verdat($usu, $con);
        $res = isset($res) ? $res:NULL;
        if($res) {
            session_start();
            $_SESSION['idusu'] = $res[0]['idusu'];
            $_SESSION['nomusu'] = $res[0]['nomusu'];
            $_SESSION['apeusu'] = $res[0]['apeusu'];
            $_SESSION['idper'] = $res[0]['idper'];
            $_SESSION['nomper'] = $res[0]['nomper'];
            $_SESSION['pgini'] = $res[0]['pgini'];
            $_SESSION['insper'] = $res[0]['insper'];
            $_SESSION['updper'] = $res[0]['updper'];
            $_SESSION['eliper'] = $res[0]['eliper'];
            $_SESSION['aut'] = "Gf54T7&=lq@";
            echo '<script>window.location="../home.php";</script>';
        }
    }
    function verdat($usu, $con) {
        $pass = sha1(md5($con."#N1co26"))."#N1c0fu3nt3s*";
        //echo $pass;
        //die(); //para ver la contraseña encriptada "clave123"
        $sql = "SELECT u.idusu, u.ndusu, u.nomusu, u.apeusu, u.idper, p.nomper, p.pgini, p.insper, p.updper, p.eliper, u.corusu, u.idubi, ub.nomubi FROM usuario AS u INNER JOIN perfil AS p ON u.idper = p.idper LEFT JOIN ubicacion AS ub ON u.idubi = ub.idubi WHERE u.actusu = 1 AND u.ndusu = :ndusu AND u.conusu = :conusu;";
        $modelo = new Conexion();
        $conexion = $modelo->get_conexion();
        $result = $conexion->prepare($sql);
        $result->bindParam(':ndusu', $usu);
        $result->bindParam(':conusu', $pass);
        $result->execute();
        return $result->fetchAll(PDO::FETCH_ASSOC);
    }
?>