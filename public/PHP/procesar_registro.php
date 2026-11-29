<?php
// =====================================================
// procesar_registro.php: recibe el formulario de registro.html y crea el usuario nuevo.
// Si todo sale bien, inicia sesión y redirige a inicio.php.
// =====================================================

// Activa las sesiones, para poder iniciar sesión apenas se crea la cuenta
session_start();
// Conexión a la base de datos y funciones comunes (mostrar_error)
include "includes/conexion.php";

// Leemos los datos enviados por el formulario
$nombre = $_POST["nombre"];
$correo = $_POST["correo"];
$institucion = $_POST["institucion"];
// La contraseña se deja tal cual: se cifra más abajo
$password = $_POST["password"];

// Validación (el formulario ya controla que no haya campos vacíos y que el correo sea válido).
// strlen() cuenta los caracteres de la contraseña: si son menos de 6, mostramos un error.
if (strlen($password) < 6) {
    mostrar_error("La contraseña debe tener al menos 6 caracteres");
}

// Revisamos que el correo no esté usado por otra cuenta
$sql = "SELECT id FROM usuarios WHERE correo = '$correo'";
$resultado = mysqli_query($conexion, $sql);
// mysqli_num_rows() cuenta cuántas filas devolvió la consulta: si hay alguna, el correo ya existe
if (mysqli_num_rows($resultado) > 0) {
    mostrar_error("Ese correo ya está registrado");
}

// La contraseña NUNCA se guarda tal cual: se guarda "encriptada" (cifrada).
// password_hash() la convierte en un texto ilegible que no se puede revertir;
// después, password_verify() (en el login) compara contra ese texto.
$password_hash = password_hash($password, PASSWORD_DEFAULT);

// Guardamos al usuario nuevo (INSERT agrega una fila a la tabla usuarios)
$sql = "INSERT INTO usuarios (nombre, correo, institucion, password_hash)
        VALUES ('$nombre', '$correo', '$institucion', '$password_hash')";
mysqli_query($conexion, $sql);

// Iniciamos sesión directamente.
// mysqli_insert_id() devuelve el número (id) que MySQL le asignó al usuario recién creado.
$_SESSION["usuario_id"] = mysqli_insert_id($conexion);
$_SESSION["usuario_nombre"] = $nombre;
// Lo llevamos a la pantalla de inicio
header("Location: inicio.php");
// exit corta la página para que no siga ejecutando código
exit;
?>
