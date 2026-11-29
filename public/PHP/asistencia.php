<?php
// Conecta con la base de datos (crea la variable $conexion) y trae las funciones comunes (escapar, mostrar_error)
include "includes/conexion.php";
// Si no hay sesión iniciada manda al login; si la hay, crea $usuario_id con el número del docente
include "includes/verificar_sesion.php";

// Número del curso que viene en la dirección (asistencia.php?id=3). (int) lo convierte a número
$id = (int) $_GET["id"];

// Buscamos el curso
$sql = "SELECT * FROM cursos WHERE id = $id";
$curso = mysqli_fetch_assoc(mysqli_query($conexion, $sql));

// Alumnos del curso
// ORDER BY nombre los ordena alfabéticamente
$sql = "SELECT * FROM alumnos WHERE curso_id = $id ORDER BY nombre";
$alumnos = mysqli_query($conexion, $sql);

// Si ya se tomó asistencia hoy, la cargamos en un array para mostrarla marcada
// Ejemplo del array:  $guardado[5] = "ausente";   (el alumno 5 estuvo ausente)
$hoy = date("Y-m-d");
// array() crea una lista vacía; se va llenando con lo que ya esté guardado hoy
$guardado = array();
// Pedimos el estado guardado hoy de cada alumno de este curso
$sql = "SELECT alumno_id, estado FROM asistencias WHERE curso_id = $id AND fecha = '$hoy'";
$resultado = mysqli_query($conexion, $sql);
// Recorremos las filas encontradas: cada vuelta toma una
while ($fila = mysqli_fetch_assoc($resultado)) {
    // Anotamos en la lista: la clave es el número del alumno y el valor, su estado
    $guardado[$fila["alumno_id"]] = $fila["estado"];
}

// Datos que usa header.php: $titulo es el texto de la pestaña y $activo marca la opción seleccionada del menú
$titulo = "Tomar asistencia";
$activo = "cursos";
// Dibuja la parte de arriba de la página (la estructura y el menú lateral)
include "includes/header.php";
?>

<!-- Encabezado: título, curso, fecha de hoy e indicación de uso -->
<div class="page-head">
    <div>
        <h2>Tomar asistencia</h2>
        <small><?php echo $curso["nombre"]; ?> · <?php echo date("d/m/Y"); ?></small>
        <small>Tocá el botón de cada alumno para cambiar entre Presente y Ausente.</small>
    </div>
</div>

<!-- Si el curso no tiene alumnos no hay nada que marcar: mostramos un aviso. Si tiene, el formulario
mysqli_num_rows: devuelve el número de filas encontradas -->
<?php if (mysqli_num_rows($alumnos) == 0) { ?>
    <div class="empty">Agregá alumnos al curso para tomar asistencia.</div>
<?php } else { ?>

<!-- Al enviar, los estados viajan por POST a asistencia_revisar.php, que pide confirmar antes de guardar -->
<form action="asistencia_revisar.php" method="post">
    <!-- Campo oculto con el número del curso, para que asistencia_revisar.php sepa cuál es -->
    <input type="hidden" name="curso_id" value="<?php echo $id; ?>">

    <!-- Lista con una fila por alumno -->
    <div class="list">
        <!-- while repite la fila por cada alumno del curso -->
        <?php while ($alumno = mysqli_fetch_assoc($alumnos)) { ?>
            <?php
            // Por defecto todos "presente", salvo que ya haya algo guardado hoy
            // isset($guardado[$alumno["id"]]) devuelve true si ya hay algo guardado para este alumno, es decir verifica si la clave $alumno["id"] existe en el array $guardado
            $estado = "presente";
            if (isset($guardado[$alumno["id"]])) {
                $estado = $guardado[$alumno["id"]];
            }
            ?>
            <!-- Fila de un alumno: el nombre a la izquierda y el botón a la derecha 
            span: es una etiqueta de HTML que se usa para marcar una parte pequeña de texto dentro de un elemento más grande-->
            <div class="row">
                <span class="name"><?php echo $alumno["nombre"]; ?></span>

                <!-- Un solo botón por alumno. Tocarlo marca o desmarca el casillero:
                    - sin marcar = Presente
                    - marcado    = Ausente
                    Un casillero sin marcar no envía nada al servidor, por eso va antes
                    un campo oculto con "presente". Los dos tienen el mismo name, y
                    cuando el casillero está marcado PHP se queda con el último valor
                    ("ausente"). Así siempre llega un estado para cada alumno. -->
                <label class="toggle-asistencia">
                    <input type="hidden" name="estado[<?php echo $alumno["id"]; ?>]" value="presente">
                    <input type="checkbox" name="estado[<?php echo $alumno["id"]; ?>]" value="ausente"
                        <?php if ($estado == "ausente") { echo "checked"; } ?>>
                    <span class="t-presente">Presente</span>
                    <span class="t-ausente">Ausente</span>
                </label>
            </div>
        <?php } ?>
    </div>

    <!-- Botones: guardar (envía el formulario) o cancelar (vuelve al curso sin guardar) -->
    <div class="btn-row">
        <button class="btn btn-primary">Guardar asistencia</button>
        <a class="btn btn-outline" href="curso_detalle.php?id=<?php echo $id; ?>">Cancelar</a>
    </div>
</form>

<?php } ?>

<!-- Cierra la página: termina el contenido y carga app.js -->
<?php include "includes/footer.php"; ?>
