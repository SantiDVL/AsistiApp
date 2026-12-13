<?php
include "includes/conexion.php";
include "includes/verificar_sesion.php";

$id = $_POST["id"];
mysqli_query($conexion, "DELETE FROM alumnos WHERE id = $id");

header("Location: cursos.php");
exit;
?>
