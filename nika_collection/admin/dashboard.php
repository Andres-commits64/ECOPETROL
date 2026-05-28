<?php
session_start();

if(!isset($_SESSION['rol']) || $_SESSION['rol'] != 1){

    header("Location: ../login.php");

}

?>

<h1>Panel Administrador</h1>

<h2>
Bienvenido <?php echo $_SESSION['nombre']; ?>
</h2>

<a href="../logout.php">
Cerrar Sesión
</a>