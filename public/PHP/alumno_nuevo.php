<?php
include "includes/conexion.php";
include "includes/verificar_sesion.php";

$curso_id = $_GET["curso"];

$titulo = "Nuevo alumno";
$activo = "cursos";

include "includes/header.php";
?>

<div class="encabezado"><h2>Nuevo alumno</h2></div>
<form class="tarjeta-formulario" action="guardar_alumno.php" method="post">
    <div class="grilla-formulario">
        <div class="campo">
            <label for="nombre">Nombre completo</label>
            <input type="text" id="nombre" name="nombre" required>
        </div>
        <div class="campo">
            <label for="dni">DNI</label>
            <input
                type="number"
                id="dni"
                name="dni"
                pattern="[0-9]+"
                title="Ingresá solo números">
        </div>
        <input type="hidden" name="curso_id" value="<?php echo $curso_id; ?>">
    </div>
    <div class="fila-botones">
        <button class="boton boton-primario">Guardar</button>
        <a class="boton boton-borde" href="cursos.php">Cancelar</a>
    </div>
</form>

<?php include "includes/footer.php"; ?>
