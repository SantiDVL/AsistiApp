<?php

include "includes/conexion.php";
include "includes/verificar_sesion.php";

$sql = "SELECT COUNT(*) AS total FROM cursos WHERE usuario_id = $usuario_id";

$fila = mysqli_fetch_assoc(mysqli_query($conexion, $sql));
$total_cursos = $fila["total"];

$sql = "SELECT COUNT(*) AS total FROM alumnos
        INNER JOIN cursos ON cursos.id = alumnos.curso_id
        WHERE cursos.usuario_id = $usuario_id";
$fila = mysqli_fetch_assoc(mysqli_query($conexion, $sql));
$total_alumnos = $fila["total"];

$titulo = "Inicio";
$activo = "inicio";

include "includes/header.php";
?>
<div class="encabezado">
    <h2>Hola, <?php echo $_SESSION["usuario_nombre"]; ?></h2>
</div>
<div class="grilla-2">
    <div class="tarjeta">
        <img src="img/book.svg" alt="Cursos">
        <div class="cifra"><?php echo $total_cursos; ?></div>
        <div class="cifra-titulo">Cursos</div>
    </div>
    <div class="tarjeta">
        <img src="img/users.svg" alt="Alumnos">
        <div class="cifra"><?php echo $total_alumnos; ?></div>
        <div class="cifra-titulo">Alumnos</div>
    </div>
</div>

<?php include "includes/footer.php"; ?>
