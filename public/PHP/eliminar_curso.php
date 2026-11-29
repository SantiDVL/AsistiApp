<?php
// =====================================================
// eliminar_curso.php: borra un curso (DELETE).
// Los alumnos y las asistencias de ese curso se borran solos, porque en la base de datos
// están conectados con ON DELETE CASCADE (ver database.sql).
// =====================================================

// Conexión a la base de datos y funciones comunes
include "includes/conexion.php";
// Si no hay sesión iniciada, manda al login
include "includes/verificar_sesion.php";

// Número del curso a borrar (viene del formulario del botón "Eliminar"). (int) lo convierte a número.
$id = (int) $_POST["id"];

// DELETE FROM borra la fila de la tabla cursos cuyo id coincide
mysqli_query($conexion, "DELETE FROM cursos WHERE id = $id");

// Volvemos a la lista de cursos
header("Location: cursos.php");
// exit corta la página para que no siga ejecutando código
exit;
?>
