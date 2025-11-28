<?php

function tit($tt){
    echo '
    <div class="tit-container">
        <h3 class="tit-text">'.$tt.'</h3>
    </div>
    <hr>
    ';
}


function men($err){
    //Si es string y coincide con los mensajes rápidos:
    if ($err === "Ins"){
        echo '<script>err("Datos registrados exitosamente", 1);</script>';
        return;
    }
    if ($err === "eLi"){
        echo '<script>err("Datos eliminados exitosamente", 1);</script>';
        return;
    }
    if ($err === "Upd"){
        echo '<script>err("Datos actualizados exitosamente", 1);</script>';
        return;
    }
    if ($err === "uMos"){
        echo '<script>err("Visibilidad Actualizada", 1);</script>';
        return;
    }
    if ($err === "uPer"){
        echo '<script>err("Permisos Actualizados", 1);</script>';
        return;
    }

    //Si es un Exception, extraer el mensaje real
    $msg = ($err instanceof Exception) ? $err->getMessage() : $err;

    //Manejar errores específicos por código SQL
    if (strpos($msg, "1451") !== false){
        echo '<script>err("No se puede eliminar este registro, ya que se encuentra relacionado con otros registros", 2);</script>';
        return;
    }
    if (strpos($msg, "1062") !== false){
        echo '<script>err("Registro duplicado, por favor ingrese otro código", 2);</script>';
        return;
    }

    //Error general (string o Exception)
    echo '<script>err("Se ha generado un error inesperado. Comuníquese con el administrador del sistema: ' . $msg . '", 2);</script>';
}


?>