<?php
// Recibe el formulario de alumno_nuevo.php y guarda el alumno (INSERT).
// No muestra nada: guarda y redirige a la pantalla del curso.

// Conexión a MySQL y configuración básica del formulario
include "includes/conexion.php";
// Si no hay sesión iniciada, manda al login
include "includes/verificar_sesion.php";

// Leemos los datos enviados por el formulario
$nombre = $_POST["nombre"];
$dni = $_POST["dni"];
$correo_alumno = $_POST["correo_alumno"];
// (int) convierte el curso a número
$curso_id = (int) $_POST["curso_id"];

// Guardamos el alumno nuevo (INSERT agrega una fila a la tabla alumnos)
$sql = "INSERT INTO alumnos (curso_id, nombre, dni, correo_alumno)
        VALUES ($curso_id, '$nombre', '$dni', '$correo_alumno')";
mysqli_query($conexion, $sql);

// Volvemos a la pantalla del curso, donde ya aparece el alumno nuevo
header("Location: curso_detalle.php?id=" . $curso_id);
// exit corta la ejecución para que no siga corriendo código después de redirigir
exit;
?>
