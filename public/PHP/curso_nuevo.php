<?php
include "includes/conexion.php";
include "includes/verificar_sesion.php";

$titulo = "Nuevo curso";
$activo = "cursos";
include "includes/header.php";
?>

<div class="page-head"><h2>Nuevo curso</h2></div>

<form class="form-card" action="guardar_curso.php" method="post">
    <div class="form-grid una-columna">
        <div class="field">
            <label for="nombre">Nombre</label> <!-- label muestra el texto: “Nombre” -->
            <input type="text" id="nombre" name="nombre" placeholder="3°A" required> <!-- input es donde el usuario escribe. placeholder es un texto de ejemplo que desaparece al escribir -->
        </div>
        <div class="field">
            <label for="materia">Materia</label>
            <input type="text" id="materia" name="materia" placeholder="Matemática">
        </div>
        <div class="field">
            <label for="institucion">Institución</label>
            <input type="text" id="institucion" name="institucion" value="<?php echo $usuario["institucion"]; ?>">
        </div>
    </div>
    <div class="btn-row">
        <button class="btn btn-primary">Guardar</button>
        <a class="btn btn-outline" href="cursos.php">Cancelar</a>
    </div>
</form>

<?php include "includes/footer.php"; ?>
