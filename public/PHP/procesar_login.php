<?php
// =====================================================
// procesar_login.php: recibe el formulario de login.html y revisa si el usuario existe.
// No muestra pantalla propia: si todo está bien redirige a inicio.php,
// y si no, muestra un error.
// =====================================================

// Activa las sesiones, para poder recordar quién inició sesión
session_start();
// Conexión a la base de datos y funciones comunes (mostrar_error)
include "includes/conexion.php";

// $_POST contiene los datos que envió el formulario
$correo = $_POST["correo"];
$password = $_POST["password"];

// Buscamos en la tabla usuarios al que tenga ese correo (SELECT * trae todas sus columnas)
$sql = "SELECT * FROM usuarios WHERE correo = '$correo'";
// mysqli_query() ejecuta la consulta en la base de datos
$resultado = mysqli_query($conexion, $sql);
// mysqli_fetch_assoc() toma la fila encontrada y la convierte en un array: $usuario["nombre"], $usuario["id"], etc.
// Si no encontró ningún usuario, $usuario queda vacío (false).
$usuario = mysqli_fetch_assoc($resultado);

// Si el usuario existe (&& significa "y") y la contraseña coincide, iniciamos sesión.
// password_verify() compara la contraseña escrita con la versión cifrada que está en la base.
if ($usuario && password_verify($password, $usuario["password_hash"])) {
    // Guardamos en la sesión el número y el nombre del usuario: así las otras páginas saben quién es
    $_SESSION["usuario_id"] = $usuario["id"];
    $_SESSION["usuario_nombre"] = $usuario["nombre"];
    // Lo llevamos a la pantalla de inicio
    header("Location: inicio.php");
    // exit corta la página para que no siga ejecutando código
    exit;
} else {
    // Si el correo no existe o la contraseña no coincide, mostramos un error.
    // Es el mismo mensaje en los dos casos para no revelar cuál de los dos falló.
    mostrar_error("Correo o contraseña incorrectos");
}
?>
