<?php
include "includes/conexion.php";
include "includes/verificar_sesion.php";

$sql = "SELECT * FROM usuarios WHERE id = $usuario_id";

$usuario = mysqli_fetch_assoc(mysqli_query($conexion, $sql));

$titulo = "Cuenta";
$activo = "cuenta";
include "includes/header.php";
?>

<div class="encabezado"><h2>Cuenta</h2></div>

<div class="tarjeta">
    <h3><?php echo $usuario["nombre"]; ?></h3>
</div>
<div class="grilla-2" style="margin-top:14px">
    <div class="campo">
        <label>Nombre completo</label>
        <div class="tarjeta"><?php echo $usuario["nombre"]; ?></div>
    </div>
    <div class="campo">
        <label>Correo</label>
        <div class="tarjeta"><?php echo $usuario["correo"]; ?></div>
    </div>
    <div class="campo">
        <label>Institución</label>
        <div class="tarjeta"><?php echo $usuario["institucion"]; ?></div>
    </div>
</div>

<div class="fila-botones">
    <a class="boton boton-borde" href="logout.php" onclick="return confirm('¿Cerrar sesión?');">Cerrar sesión</a>
</div>
<?php include "includes/footer.php"; ?>
