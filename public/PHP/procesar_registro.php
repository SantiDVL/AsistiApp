<?php
session_start();

include "includes/conexion.php";

$nombre = $_POST["nombre"];
$correo = $_POST["correo"];
$institucion = $_POST["institucion"];
$contrasena = $_POST["contrasena"];
$contrasena_cifrada = password_hash($contrasena, PASSWORD_DEFAULT);

$sql = "INSERT INTO usuarios (nombre, correo, institucion, password_hash)
        VALUES ('$nombre', '$correo', '$institucion', '$contrasena_cifrada')";
mysqli_query($conexion, $sql);
header("Location: login.html");

exit;
?>
