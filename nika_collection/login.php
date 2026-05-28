<?php
session_start();

include("config/conexion.php");

if(isset($_POST['login'])){

    $correo = $_POST['correo'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM usuarios WHERE correo='$correo'";

    $resultado = mysqli_query($conn,$sql);

    if(mysqli_num_rows($resultado) > 0){

        $usuario = mysqli_fetch_assoc($resultado);

        if(password_verify($password,$usuario['password'])){

            $_SESSION['id'] = $usuario['id'];
            $_SESSION['nombre'] = $usuario['nombre'];
            $_SESSION['rol'] = $usuario['rol'];

            if($usuario['rol'] == 1){

                header("Location: admin/dashboard.php");

            }else{

                header("Location: index.php");

            }

        }else{

            echo "Contraseña incorrecta";

        }

    }else{

        echo "Usuario no encontrado";

    }

}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>

<h2>Iniciar Sesión</h2>

<form method="POST">

    <input type="email" name="correo" placeholder="Correo" required>
    <br><br>

    <input type="password" name="password" placeholder="Contraseña" required>
    <br><br>

    <button type="submit" name="login">
        Entrar
    </button>

</form>

</body>
</html>