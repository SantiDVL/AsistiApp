<?php

include "includes/conexion.php";
include "includes/verificar_sesion.php";

$titulo = "Asistencia guardada";
$activo = "cursos";

include "includes/header.php";
?>

<div class="caja-confirmacion">
    <div class="icono-circulo">✓</div>
    <h2>¡Asistencia guardada!</h2>

    <a class="boton boton-primario boton-ancho" href="inicio.php">Volver al inicio</a>
    <a class="boton boton-borde boton-ancho" href="historial.php">Ver historial</a>
</div>

<?php include "includes/footer.php"; ?>
