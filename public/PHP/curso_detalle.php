<?php
include "includes/conexion.php";
include "includes/verificar_sesion.php";

$id = $_GET["id"];

$sql = "SELECT * FROM cursos WHERE id = $id";
$curso = mysqli_fetch_assoc(mysqli_query($conexion, $sql));

$sql = "SELECT * FROM alumnos WHERE curso_id = $id";
$alumnos = mysqli_query($conexion, $sql);
// Cuenta cuántos alumnos tiene el curso (se usa varias veces más abajo)
$cantidad = mysqli_num_rows($alumnos);

// Datos que usa header.php: $titulo es el texto de la pestaña (acá, el nombre del curso)
// y $activo marca la opción seleccionada del menú
$titulo = $curso["nombre"];
$activo = "cursos";
// Dibuja la parte de arriba de la página (la estructura y el menú lateral)
include "includes/header.php";
?>

<!-- Encabezado: nombre del curso, materia, cantidad de alumnos y botón para agregar un alumno -->
<div class="encabezado">
    <div>
        <h2><?php echo $curso["nombre"]; ?></h2>
        <small><?php echo $curso["materia"]; ?> · <?php echo $cantidad; ?> alumnos</small>
    </div>
    <!-- ?curso=número deja el curso ya elegido en el formulario de alumno nuevo -->
    <a class="boton boton-primario" href="alumno_nuevo.php?curso=<?php echo $id; ?>">+ Alumno</a>
</div>

<!-- Sin alumnos: mostramos un aviso. Con alumnos: mostramos la lista -->
<?php if ($cantidad == 0) { ?>
    <div class="vacio">Este curso todavía no tiene alumnos.</div>
<?php } else { ?>

    <!-- Una tarjeta por alumno, en dos columnas -->
    <div class="grilla-2">
        <!-- while repite el bloque por cada alumno del curso -->
        <?php while ($alumno = mysqli_fetch_assoc($alumnos)) { ?>
            <a class="tarjeta" href="alumno.php?id=<?php echo $alumno["id"]; ?>">
                <h3><?php echo $alumno["nombre"]; ?></h3>
                <!-- El DNI se muestra debajo del nombre -->
                <small>DNI <?php echo $alumno["dni"]; ?></small>
            </a>
        <?php } ?>
    </div>

<?php } ?>

<!-- Botones de abajo: tomar asistencia (solo si hay alumnos) y eliminar el curso -->
<div class="fila-botones">
    <?php if ($cantidad > 0) { ?>
        <a class="boton boton-primario" href="asistencia.php?id=<?php echo $id; ?>">Tomar asistencia</a>
    <?php } ?>

    <!-- confirm() muestra un cuadro "Aceptar / Cancelar" antes de enviar el formulario 
    onsubmit es un evento que se ejecuta cuando el usuario intenta enviar un formulario.-->
    <form action="eliminar_curso.php" method="post"
        onsubmit="return confirm('¿Seguro que querés eliminar este curso con todos sus alumnos?');">
        <!-- Campo oculto: envía el número del curso a eliminar_curso.php sin que se vea en pantalla -->
        <input type="hidden" name="id" value="<?php echo $id; ?>">
        <button class="boton boton-borde">Eliminar curso</button>
    </form>
</div>

<!-- Cierra la página: termina el contenido -->
<?php include "includes/footer.php"; ?>
