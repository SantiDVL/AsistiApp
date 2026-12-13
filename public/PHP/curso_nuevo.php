<?php
include "includes/conexion.php";
include "includes/verificar_sesion.php";

$titulo = "Nuevo curso";
$activo = "cursos";
include "includes/header.php";
?>

<div class="encabezado"><h2>Nuevo curso</h2></div>

<form class="tarjeta-formulario" action="guardar_curso.php" method="post">
    <div class="grilla-formulario una-columna">
        <div class="campo">
            <label for="nombre">Nombre</label> <!-- label muestra el texto: “Nombre” -->
            <input type="text" id="nombre" name="nombre" placeholder="3°A" required> <!-- input es donde el usuario escribe. placeholder es un texto de ejemplo que desaparece al escribir -->
        </div>
        <div class="campo">
            <label for="materia">Materia</label>
            <input type="text" id="materia" name="materia" placeholder="Matemática">
        </div>
        <div class="campo">
            <label for="institucion">Institución</label>
            <input type="text" id="institucion" name="institucion" value="<?php echo $usuario["institucion"]; ?>">
        </div>
    </div>
    <div class="fila-botones">
        <button class="boton boton-primario">Guardar</button>
        <a class="boton boton-borde" href="cursos.php">Cancelar</a>
    </div>
</form>

<?php include "includes/footer.php"; ?>
