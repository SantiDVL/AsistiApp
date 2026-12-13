<?php

include "includes/conexion.php";
include "includes/verificar_sesion.php";

$curso_id = $_GET["curso"];
$fecha = $_GET["fecha"];


$sql = "SELECT * FROM cursos WHERE id = $curso_id";
$curso = mysqli_fetch_assoc(mysqli_query($conexion, $sql));

$sql = "SELECT alumnos.nombre, asistencias.estado
        FROM asistencias
        INNER JOIN alumnos ON alumnos.id = asistencias.alumno_id
        WHERE asistencias.curso_id = $curso_id AND asistencias.fecha = '$fecha'
        ORDER BY alumnos.nombre";

$resultado = mysqli_query($conexion, $sql);

$filas = array();

while ($fila = mysqli_fetch_assoc($resultado)) {
    $filas[] = $fila;
}

$nombre_curso = $curso["nombre"];
if ($curso["materia"] != "") {
    $nombre_curso .= " · " . $curso["materia"];
}

$fecha_texto = $fecha;
$titulo = "Detalle de asistencia";
$activo = "historial";
include "includes/header.php";
?>

<div class="encabezado">
    <div>
        <h2><?php echo $nombre_curso; ?></h2>
        <small><?php echo $fecha_texto; ?> </small>
    </div>
</div>

<div class="lista">
    <?php foreach ($filas as $fila) { ?>
        <div class="fila">
            <span class="nombre"><?php echo $fila["nombre"]; ?></span>
            <?php if ($fila["estado"] == "presente") { ?>
                <span class="estado estado-presente">Presente</span>
            <?php } else { ?>
                <span class="estado estado-ausente">Ausente</span>
            <?php } ?>
        </div>
    <?php } ?>
</div>

<div class="fila-botones">
    <a class="boton boton-primario" href="historial.php">Volver al historial</a>
</div>

<?php include "includes/footer.php"; ?>
