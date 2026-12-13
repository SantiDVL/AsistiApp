<?php
include "includes/conexion.php";
include "includes/verificar_sesion.php";

$nombre = $_POST["nombre"];
$materia = $_POST["materia"];
$institucion = $_POST["institucion"];

$sql = "INSERT INTO cursos (usuario_id, nombre, materia, institucion)
        VALUES ($usuario_id, '$nombre', '$materia', '$institucion')";
mysqli_query($conexion, $sql);

header("Location: cursos.php");
exit;
?>
