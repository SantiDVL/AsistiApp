<?php
include "includes/conexion.php";
include "includes/verificar_sesion.php";

$id = (int) $_GET["id"];

// Buscamos el alumno (y el nombre de su curso), solo si es de este usuario
// INNER JOIN une cada alumno con su curso; AS curso_nombre le da nombre a ese dato.
// WHERE cursos.usuario_id = $usuario_id asegura que solo se pueda ver un alumno de un curso propio.
// Si no se encuentra, redirige a cursos.php (por ejemplo si el id es de otro usuario o no existe).

$sql = "SELECT alumnos.*, cursos.nombre AS curso_nombre
        FROM alumnos
        INNER JOIN cursos ON cursos.id = alumnos.curso_id
        WHERE alumnos.id = $id AND cursos.usuario_id = $usuario_id";

// mysqli_num_rows() devuelve la cantidad de filas que devolvió la consulta: si es 0, no se encontró.
// header("Location: cursos.php") redirige a cursos.php, y exit corta la página para que no siga ejecutando código.
$resultado = mysqli_query($conexion, $sql);
if (mysqli_num_rows($resultado) == 0) {
    header("Location: cursos.php");
    exit;
}
// Guardamos los datos del alumno en un array: $alumno["nombre"], $alumno["dni"], $alumno["curso_nombre"], etc.
$alumno = mysqli_fetch_assoc($resultado);

// Contamos sus asistencias y faltas
$sql = "SELECT
            SUM(estado = 'presente') AS presentes,
            SUM(estado = 'ausente') AS ausentes
        FROM asistencias WHERE alumno_id = $id";
$conteo = mysqli_fetch_assoc(mysqli_query($conexion, $sql));
$presentes = (int) $conteo["presentes"];
$ausentes = (int) $conteo["ausentes"];

$titulo = $alumno["nombre"];
$activo = "cursos";
include "includes/header.php";
?>
<!-- Encabezado de la página: nombre del alumno y curso, y botón para editar -->
<div class="page-head">
    <div>
        <h2><?php echo $alumno["nombre"]; ?></h2>
        <small><?php echo $alumno["curso_nombre"]; ?></small>
    </div>
    <a class="btn btn-outline" href="alumno_editar.php?id=<?php echo $id; ?>">Editar</a>
</div>

<div class="grid-2">
    <div class="card"><div class="stat-label">Asistencias</div><div class="stat"><?php echo $presentes; ?></div></div>
    <div class="card"><div class="stat-label">Faltas</div><div class="stat"><?php echo $ausentes; ?></div></div>
</div>

<div class="grid-2" style="margin-top:14px">
    <div class="field"><label>DNI / Matrícula</label><div class="card"><?php echo $alumno["dni"]; ?></div></div>
    <div class="field"><label>Correo del alumno</label><div class="card"><?php echo $alumno["correo_alumno"]; ?></div></div>
    <div class="field"><label>Curso</label><div class="card"><?php echo $alumno["curso_nombre"]; ?></div></div>
</div>

<div class="btn-row">
    <a class="btn btn-outline" href="curso_detalle.php?id=<?php echo $alumno["curso_id"]; ?>">Volver</a>

    <form action="eliminar_alumno.php" method="post"
        onsubmit="return confirm('¿Seguro que querés eliminar a este alumno?');">
        <input type="hidden" name="id" value="<?php echo $id; ?>">
        <button class="btn btn-outline">Eliminar alumno</button>
    </form>
</div>

<?php include "includes/footer.php"; ?>
