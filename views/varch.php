<?php
include("controllers/carch.php");
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Gestión de Archivos</title>
<style>
    body {
        font-family: Arial, sans-serif;
        background: rgba(0,0,0,0.4);
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
    }

    .ventana {
        background: #fff;
        border-radius: 10px;
        box-shadow: 0 0 15px rgba(0,0,0,0.3);
        width: 500px;
        padding: 20px;
        text-align: center;
        position: relative;
    }

    h2 {
        color: #333;
        margin-bottom: 15px;
    }

    form {
        margin-bottom: 20px;
    }

    input[type="file"] {
        width: 90%;
        padding: 8px;
        border: 1px solid #ccc;
        border-radius: 8px;
        margin: 8px 0;
    }

    select, input[type="text"], button {
        width: 90%;
        padding: 8px;
        margin: 6px 0;
        border-radius: 8px;
        border: 1px solid #ccc;
    }

    button {
        background: #1a73e8;
        color: white;
        font-weight: bold;
        cursor: pointer;
    }

    button:hover {
        background: #155bb5;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 15px;
        font-size: 14px;
    }

    th, td {
        border: 1px solid #ccc;
        padding: 6px;
        text-align: center;
    }

    th {
        background-color: #f0f0f0;
    }

    .cerrar {
        position: absolute;
        top: 10px;
        right: 15px;
        color: red;
        font-weight: bold;
        cursor: pointer;
    }
</style>
</head>
<body>

<div class="ventana">
    <span class="cerrar" onclick="window.close()">X</span>
    <h2>Carga Masiva de Archivos</h2>

    <form action="" method="post" enctype="multipart/form-data">
        <input type="hidden" name="ope" value="SaVe">

        <label>Tipo de Archivo (idval):</label><br>
        <input type="text" name="idval" required><br>

        <label>ID Publicación (idpub):</label><br>
        <input type="text" name="idpub" required><br>

        <label>Selecciona los archivos:</label><br>
        <input type="file" name="archivos[]" multiple required><br>

        <button type="submit">Subir Archivos</button>
    </form>

    <!--<h3>Archivos Cargados</h3>
    <table>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Ruta</th>
            <th>Acción</th>
        </tr>
        <?php if (!empty($dtAll)): ?>
            <?php foreach ($dtAll as $row): ?>
            <tr>
                <td><?php echo $row['idarc']; ?></td>
                <td><?php echo $row['nomarc']; ?></td>
                <td><?php echo $row['urlarchivo']; ?></td>
                <td>
                    <a href="?ope=eLi&idarc=<?php echo $row['idarc']; ?>" onclick="return confirm('¿Eliminar archivo?')">🗑️</a>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="4">No hay archivos cargados</td></tr>
        <?php endif; ?>
    </table>-->
</div>

</body>
</html>
