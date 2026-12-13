<?php

include "includes/conexion.php";
include "includes/verificar_sesion.php";


$curso_id = $_POST["curso_id"];
$hoy = date("Y-m-d");
$estados = $_POST["estado"];

$sql = "SELECT id FROM alumnos WHERE curso_id = $curso_id";
$alumnos = mysqli_query($conexion, $sql);


while ($alumno = mysqli_fetch_assoc($alumnos)) {
    $alumno_id = $alumno["id"];
    $estado = $estados[$alumno_id];
    $sql = "INSERT INTO asistencias (alumno_id, curso_id, fecha, estado)
            VALUES ($alumno_id, $curso_id, '$hoy', '$estado')";
    mysqli_query($conexion, $sql);
}
header("Location: asistencia_ok.php?id=" . $curso_id);
exit;
?>
