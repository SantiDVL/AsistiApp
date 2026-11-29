<?php
// =====================================================
// asistencia_revisar.php: pantalla intermedia entre "Tomar asistencia" y el guardado.
// Muestra un resumen y pide confirmar. Todavía NO guarda nada en la base de datos:
// la asistencia se guarda recién cuando se confirma, en guardar_asistencia.php.
// =====================================================

// Conexión a la base de datos y funciones comunes (mostrar_error)
include "includes/conexion.php";
// Si no hay sesión iniciada, manda al login
include "includes/verificar_sesion.php";

// Datos que envió el formulario de asistencia.php.
// (int) convierte el número del curso en número.
$curso_id = (int) $_POST["curso_id"];
// $_POST["estado"] es un array: [id_del_alumno] => "presente" o "ausente"
$estados = $_POST["estado"];

// Buscamos el nombre del curso para mostrarlo en la pantalla
$sql = "SELECT nombre FROM cursos WHERE id = $curso_id";
$curso = mysqli_fetch_assoc(mysqli_query($conexion, $sql));

// Alumnos del curso, ordenados por nombre
$sql = "SELECT id, nombre FROM alumnos WHERE curso_id = $curso_id ORDER BY nombre";
$alumnos = mysqli_query($conexion, $sql);

// Contadores de cada estado, y dos listas:
//   $ausentes_nombres: los nombres de quienes faltaron (para mostrarlos)
//   $a_guardar: el estado de cada alumno (para reenviarlo al confirmar)
$presentes = 0;
$ausentes = 0;
$ausentes_nombres = array();
$a_guardar = array();

// while repite el bloque por cada alumno del curso
while ($alumno = mysqli_fetch_assoc($alumnos)) {
    // Solo se acepta "ausente"; cualquier otro valor cuenta como "presente"
    $estado = "presente";
    if ($estados[$alumno["id"]] == "ausente") {
        $estado = "ausente";
    }

    // Anotamos el estado del alumno (la clave es su número)
    $a_guardar[$alumno["id"]] = $estado;

    // Sumamos al contador que corresponda. [] agrega un elemento al final de la lista.
    if ($estado == "ausente") {
        $ausentes++;
        $ausentes_nombres[] = $alumno["nombre"];
    } else {
        $presentes++;
    }
}

// Datos que usa header.php: el texto de la pestaña y la opción marcada del menú
$titulo = "Confirmar asistencia";
$activo = "cursos";
// Dibuja la parte de arriba de la página (menú lateral)
include "includes/header.php";
?>

<!-- Caja centrada, con el mismo estilo que la pantalla de "Asistencia guardada" -->
<div class="ok-box">
    <!-- Círculo con un signo de pregunta -->
    <div class="modal-icon">?</div>
    <h2>¿Está todo bien?</h2>
    <!-- Nombre del curso y una explicación de lo que pasa al confirmar -->
    <small><?php echo $curso["nombre"]; ?> · Revisá la asistencia antes de guardarla.</small>
    <small>Si ya tomaste asistencia hoy en este curso, esta reemplaza a la anterior.</small>

    <!-- Dos tarjetas con la cantidad de presentes y ausentes -->
    <div class="grid-2">
        <div class="card"><div class="stat-label">Presentes</div><div class="stat"><?php echo $presentes; ?></div></div>
        <div class="card"><div class="stat-label">Ausentes</div><div class="stat"><?php echo $ausentes; ?></div></div>
    </div>

    <!-- Al confirmar, los datos viajan por POST a guardar_asistencia.php, que es quien guarda.
        Como los estados ya no están en pantalla, se reenvían con campos ocultos. -->
    <form action="guardar_asistencia.php" method="post">
        <!-- Campo oculto con el número del curso -->
        <input type="hidden" name="curso_id" value="<?php echo $curso_id; ?>">

        <!-- Un campo oculto por alumno: estado[5] = "ausente", etc. -->
        <?php foreach ($a_guardar as $alumno_id => $estado) { ?>
            <input type="hidden" name="estado[<?php echo $alumno_id; ?>]" value="<?php echo $estado; ?>">
        <?php } ?>

        <!-- Confirmar guarda la asistencia -->
        <button class="btn btn-primary btn-block">Confirmar y guardar</button>
        <!-- Volver regresa a la pantalla anterior para corregir; el navegador conserva lo marcado -->
        <a class="btn btn-outline btn-block" href="javascript:history.back()">Volver y corregir</a>
    </form>
</div>

<!-- Cierra la página: termina el contenido y carga app.js -->
<?php include "includes/footer.php"; ?>
