<?php
include "includes/conexion.php";
include "includes/verificar_sesion.php";

$nombre = $_POST["nombre"];
$dni = $_POST["dni"];
$curso_id = $_POST["curso_id"];

$sql = "INSERT INTO alumnos (curso_id, nombre, dni)
        VALUES ($curso_id, '$nombre', '$dni')";
mysqli_query($conexion, $sql);


header("Location: curso_detalle.php?id=" . $curso_id);
exit;
?>
