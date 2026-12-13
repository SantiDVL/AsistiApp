<?php
include "includes/conexion.php";
include "includes/verificar_sesion.php";

$sql = "SELECT asistencias.curso_id, cursos.nombre AS curso, cursos.materia, asistencias.fecha
        FROM asistencias
        INNER JOIN cursos ON cursos.id = asistencias.curso_id
        WHERE cursos.usuario_id = $usuario_id
        GROUP BY asistencias.curso_id, asistencias.fecha";

$resultado = mysqli_query($conexion, $sql);

$titulo = "Historial";
$activo = "historial";
include "includes/header.php";
?>

<div class="encabezado"><h2>Historial</h2></div>

<?php if (mysqli_num_rows($resultado) == 0) { ?>
    <div class="vacio">Todavía no hay asistencias registradas.</div>
<?php } else { ?>
    <div class="lista">
        <?php while ($fila = mysqli_fetch_assoc($resultado)) { ?>
            <a class="fila"
                href="historial_detalle.php?curso=<?php echo $fila["curso_id"]; ?>&fecha=<?php echo $fila["fecha"]; ?>">
                <span class="nombre"><?php echo $fila["fecha"]; ?> · <?php echo $fila["curso"] . " " . $fila["materia"]; ?></span>
            </a>
        <?php } ?>
    </div>
<?php } ?>

<?php include "includes/footer.php"; ?>
