<!-- ===== Vista del Login ===== -->
<div class="login-container">
<div class="inis">
<h2>Inicio de Sesión</h2>

<form name="frm1" action="models/control.php" method="POST">
    <div class="row">

        <div class="form-group col-md-12">
            <label for="usu"><i class="fa-solid fa-user"></i> Usuario</label>
            <input type="text" name="usu" id="usu" class="form-control" required>
        </div>

        <div class="form-group col-md-12">
            <br>
            <label for="pass"><i class="fa-solid fa-key"></i> Contraseña</label>
            <input type="password" name="pass" id="pass" class="form-control" required>
            <br>
        </div>

        <?php 
        $err = isset($_GET['err']) ? ($_GET['err']) : NULL;
        if ($err == "ok") {
        ?>
        <div class="form-group col-md-12 derr">
            Ha ingresado un usuario o contraseña erróneos. Intente nuevamente.
        </div>
        <?php } ?>

        <div class="form-group col-md-12">
            <br>
            <input type="submit" value="INGRESAR" class="form-control btn-login">
        </div>

        <div class="form-group col-md-12 recover">
            <a href="#">¿Olvidaste tu contraseña?</a>
        </div>

    </div>
</form>
</div>
</div>
