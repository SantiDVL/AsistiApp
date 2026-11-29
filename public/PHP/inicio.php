<?php
// Conecta con la base de datos (crea la variable $conexion) y trae las funciones comunes (escapar, mostrar_error)
include "includes/conexion.php";
// Si no hay sesión iniciada manda al login; si la hay, crea $usuario_id con el número del docente
include "includes/verificar_sesion.php";

// Cantidad de cursos del usuario
// COUNT(*) cuenta las filas; AS total le pone el nombre "total" al resultado.
// WHERE deja solo los cursos del docente que inició sesión.
$sql = "SELECT COUNT(*) AS total FROM cursos WHERE usuario_id = $usuario_id";
// mysqli_query() ejecuta la consulta y mysqli_fetch_assoc() toma la fila del resultado como array.
// Acá tiene una sola columna, por eso se lee con $fila["total"].
$fila = mysqli_fetch_assoc(mysqli_query($conexion, $sql));
// Guardamos el número en una variable para mostrarlo más abajo, en el HTML
$total_cursos = $fila["total"];

// Cantidad de alumnos (de todos sus cursos)
// INNER JOIN une cada alumno con su curso, para saber de qué docente es.
// WHERE cuenta solo los alumnos de los cursos de este docente.
$sql = "SELECT COUNT(*) AS total FROM alumnos
        INNER JOIN cursos ON cursos.id = alumnos.curso_id
        WHERE cursos.usuario_id = $usuario_id";
$fila = mysqli_fetch_assoc(mysqli_query($conexion, $sql));
$total_alumnos = $fila["total"];

// Datos que usa header.php: $titulo es el texto de la pestaña y $activo marca la opción seleccionada del menú
$titulo = "Inicio";
$activo = "inicio";
// Dibuja la parte de arriba de la página (la estructura y el menú lateral)
include "includes/header.php";
?>

<!-- Encabezado de la página con el saludo -->
<div class="page-head">
    <!-- $_SESSION["usuario_nombre"] es el nombre que se guardó al iniciar sesión; echo lo escribe en la página -->
    <h2>Hola, <?php echo $_SESSION["usuario_nombre"]; ?> 👋</h2>
</div>

<!-- Grilla de dos columnas con dos tarjetas: cantidad de cursos y de alumnos -->
<div class="grid-2">
    <!-- Tarjeta de cursos: es un enlace que lleva a la lista de cursos -->
    <a class="card" href="cursos.php">
        <img src="img/book.svg" alt="Cursos">
        <!-- Número grande: el total que se calculó arriba -->
        <div class="stat"><?php echo $total_cursos; ?></div>
        <div class="stat-label">Cursos</div>
    </a>
    <!-- Tarjeta de alumnos: no es un enlace, solo muestra el total -->
    <div class="card">
        <img src="img/users.svg" alt="Alumnos">
        <div class="stat"><?php echo $total_alumnos; ?></div>
        <div class="stat-label">Alumnos</div>
    </div>
</div>

<!-- Botones de acceso rápido -->
<h3 class="section-title">Accesos rápidos</h3>
<div class="btn-row sin-margen">
    <!-- ?tomar=1 hace que la lista de cursos lleve directo a tomar asistencia (ver cursos.php) -->
    <a class="btn btn-primary" href="cursos.php?tomar=1">Tomar asistencia</a>
    <!-- Lleva al formulario para crear un curso -->
    <a class="btn btn-outline" href="curso_nuevo.php">Crear curso</a>
</div>

<!-- Cierra la página: termina el contenido y carga app.js -->
<?php include "includes/footer.php"; ?>
