<?php
/*
  Archivo: procesar.php
  Rol: Recibir los datos enviados por el formulario mediante POST
       y mostrarlos en una tabla HTML.
*/

$nombre = $_POST['nombre'];
$correo = $_POST['correo'];
$contrasena = $_POST['contrasena'];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Datos Registrados</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h1>Datos del Usuario Registrado</h1>

    <table border="1" cellpadding="10" style="margin: 0 auto;">
        <tr>
            <th>Campo</th>
            <th>Valor</th>
        </tr>

        <tr>
            <td>Nombre</td>
            <td><?php echo htmlspecialchars($nombre); ?></td>
        </tr>

        <tr>
            <td>Correo Electrónico</td>
            <td><?php echo htmlspecialchars($correo); ?></td>
        </tr>

        <tr>
            <td>Contraseña</td>
            <td><?php echo htmlspecialchars($contrasena); ?></td>
        </tr>
    </table>

    <br>
    <a href="index.html">Volver al formulario</a>
</div>

</body>
</html>
