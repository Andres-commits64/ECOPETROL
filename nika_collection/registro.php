<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

include("config/conexion.php");

<?php
include("config/conexion.php");

if(isset($_POST['registrar'])){

    $nombre = $_POST['nombre'];
    $correo = $_POST['correo'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO usuarios(nombre,correo,password,rol)
            VALUES('$nombre','$correo','$password',2)";

    mysqli_query($conn,$sql);

    echo "Usuario registrado correctamente";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Registro</title>
</head>
<body>

<h2>Registro Usuario</h2>

<form method="POST">

    <input type="text" name="nombre" placeholder="Nombre" required>
    <br><br>

    <input type="email" name="correo" placeholder="Correo" required>
    <br><br>

    <input type="password" name="password" placeholder="Contraseña" required>
    <br><br>

    <button type="submit" name="registrar">
        Registrarse
    </button>

</form>

</body>
</html>