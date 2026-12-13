<?php
include "includes/conexion.php";
include "includes/verificar_sesion.php";

$sql = "SELECT cursos.*
        FROM cursos
        WHERE cursos.usuario_id = $usuario_id
        ORDER BY cursos.nombre";

$resultado = mysqli_query($conexion, $sql);
$cantidad = mysqli_num_rows($resultado);
$titulo = "Cursos";
$activo = "cursos";

include "includes/header.php";
?>
<div class="encabezado">
    <div>
        <h2>Cursos</h2>
        <small><?php echo $cantidad; ?> cursos</small>
    </div>
    <a class="boton boton-primario" href="curso_nuevo.php">+ Nuevo curso</a>
</div>
<?php if ($cantidad == 0) { ?>
    <div class="vacio">Todavía no creaste ningún curso.</div>
<?php } else { ?>
    <div class="grilla-2">
        <?php while ($curso = mysqli_fetch_assoc($resultado)) { ?>
            <a class="tarjeta" href="curso_detalle.php?id=<?php echo $curso["id"]; ?>">
                <h3><?php echo $curso["nombre"]; ?></h3>
                <small><?php echo $curso["materia"]; ?></small>
            </a>
        <?php } ?>
    </div>
<?php } ?>
<?php include "includes/footer.php"; ?>
