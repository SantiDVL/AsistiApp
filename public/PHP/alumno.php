<?php
include "includes/conexion.php";
include "includes/verificar_sesion.php";

$id = $_GET["id"];

$sql = "SELECT alumnos.*, cursos.nombre AS curso_nombre
        FROM alumnos
        INNER JOIN cursos ON cursos.id = alumnos.curso_id
        WHERE alumnos.id = $id AND cursos.usuario_id = $usuario_id";

$resultado = mysqli_query($conexion, $sql);
if (mysqli_num_rows($resultado) == 0) {
    header("Location: cursos.php");
    exit;
}

$alumno = mysqli_fetch_assoc($resultado);

$sql = "SELECT
            SUM(estado = 'presente') AS presentes,
            SUM(estado = 'ausente') AS ausentes
        FROM asistencias WHERE alumno_id = $id";

$conteo = mysqli_fetch_assoc(mysqli_query($conexion, $sql));
$presentes = $conteo["presentes"];
$ausentes = $conteo["ausentes"];

$titulo = $alumno["nombre"];
$activo = "cursos";
include "includes/header.php";
?>

<div class="encabezado">
    <div>
        <h2><?php echo $alumno["nombre"]; ?></h2>
        <small><?php echo $alumno["curso_nombre"]; ?></small>
    </div>
</div>

<div class="grilla-2">
    <div class="tarjeta"><div class="cifra-titulo">Asistencias</div><div class="cifra"><?php echo $presentes; ?></div></div>
    <div class="tarjeta"><div class="cifra-titulo">Faltas</div><div class="cifra"><?php echo $ausentes; ?></div></div>
</div>

<div class="grilla-2" style="margin-top:14px">
    <div class="campo"><label>DNI / Matrícula</label><div class="tarjeta"><?php echo $alumno["dni"]; ?></div></div>
    <div class="campo"><label>Curso</label><div class="tarjeta"><?php echo $alumno["curso_nombre"]; ?></div></div>
</div>

<div class="fila-botones">
    <a class="boton boton-borde" href="curso_detalle.php?id=<?php echo $alumno["curso_id"]; ?>">Volver</a>

    <form action="eliminar_alumno.php" method="post">
        <input type="hidden" name="id" value="<?php echo $id; ?>">
        <button class="boton boton-borde">Eliminar alumno</button>
    </form>
</div>

<?php include "includes/footer.php"; ?>
