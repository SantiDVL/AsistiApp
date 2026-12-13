<?php

session_start();

include "includes/conexion.php";

$correo = $_POST["correo"];
$contrasena = $_POST["contrasena"];

$sql = "SELECT * FROM usuarios WHERE correo = '$correo'";
$resultado = mysqli_query($conexion, $sql);
$usuario = mysqli_fetch_assoc($resultado);

if ($usuario && password_verify($contrasena, $usuario["password_hash"])) {
    $_SESSION["usuario_id"] = $usuario["id"];
    $_SESSION["usuario_nombre"] = $usuario["nombre"];

    header("Location: inicio.php");
    exit;

} else {
    header("Location: login.html");
    exit;
}
?>
