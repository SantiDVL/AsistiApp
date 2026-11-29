<?php
// Conecta con la base de datos (crea la variable $conexion) y trae las funciones comunes (escapar, mostrar_error)
include "includes/conexion.php";
// Si no hay sesión iniciada manda al login; si la hay, crea $usuario_id con el número del docente
include "includes/verificar_sesion.php";

// Traemos los cursos del usuario y cuántos alumnos tiene cada uno
// Pedimos los cursos de este docente y cuántos alumnos tiene cada uno:
//   cursos.*             trae todas las columnas del curso
//   COUNT(alumnos.id)    cuenta sus alumnos (AS cantidad le da ese nombre)
//   LEFT JOIN            une con alumnos y conserva también los cursos sin alumnos (con 0)
//   WHERE                deja solo los cursos del docente que inició sesión
//   GROUP BY             agrupa por curso, para contar los alumnos de cada uno por separado
//   ORDER BY             los ordena por nombre
$sql = "SELECT cursos.*, COUNT(alumnos.id) AS cantidad
        FROM cursos
        LEFT JOIN alumnos ON alumnos.curso_id = cursos.id
        WHERE cursos.usuario_id = $usuario_id
        GROUP BY cursos.id
        ORDER BY cursos.nombre";
// Ejecuta la consulta; $resultado guarda las filas encontradas
$resultado = mysqli_query($conexion, $sql);
// Cuenta cuántos cursos devolvió la consulta
$cantidad = mysqli_num_rows($resultado);

// Si viene ?tomar=1 en la dirección, los cursos llevan directo a tomar asistencia
// $tomar vale true o false según exista "tomar" en la dirección
$tomar = isset($_GET["tomar"]);

// Datos que usa header.php: $titulo es el texto de la pestaña y $activo marca la opción seleccionada del menú
$titulo = "Cursos";
$activo = "cursos";
// Dibuja la parte de arriba de la página (la estructura y el menú lateral)
include "includes/header.php";
?>

<!-- Encabezado: título, cantidad de cursos y botón para crear uno nuevo -->
<div class="page-head">
    <div>
        <!-- Si venimos de "Tomar asistencia" el título dice "Elegí un curso"; si no, "Cursos" -->
        <h2><?php if ($tomar) { echo "Elegí un curso"; } else { echo "Cursos"; } ?></h2>
        <small><?php echo $cantidad; ?> cursos</small>
    </div>
    <a class="btn btn-primary" href="curso_nuevo.php">+ Nuevo curso</a>
</div>

<!-- Si el docente no tiene cursos mostramos un aviso; si tiene, la lista -->
<?php if ($cantidad == 0) { ?>
    <div class="empty">Todavía no creaste ningún curso.</div>
<?php } else { ?>
    <!-- Grilla de dos columnas con una tarjeta por curso -->
    <div class="grid-2">
        <!-- while repite el bloque por cada curso: mysqli_fetch_assoc() toma el siguiente
            como array ($curso["nombre"], etc.) y termina cuando no quedan más -->
        <?php while ($curso = mysqli_fetch_assoc($resultado)) { ?>
            <?php
            // Elegimos a dónde lleva la tarjeta: a tomar asistencia o al detalle del curso
            // Si el usuario uso el acceso directo "Tomar asistencia", los cursos llevan a asistencia.php; si no, a curso_detalle.php
            if ($tomar) {
                $destino = "asistencia.php?id=" . $curso["id"];
            } else {
                $destino = "curso_detalle.php?id=" . $curso["id"];
            }
            ?>
            <!-- La tarjeta completa es un enlace a la dirección guardada en $destino -->
            <a class="card" href="<?php echo $destino; ?>">
                <!-- Nombre del curso y, debajo, su materia y la cantidad de alumnos -->
                <h3><?php echo $curso["nombre"]; ?></h3>
                <small><?php echo $curso["materia"]; ?> · <?php echo $curso["cantidad"]; ?> alumnos</small>
            </a>
        <?php } ?>
    </div>
<?php } ?>

<!-- Cierra la página: termina el contenido y carga app.js -->
<?php include "includes/footer.php"; ?>
