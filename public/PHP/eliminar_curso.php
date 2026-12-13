<?php

include "includes/conexion.php";
include "includes/verificar_sesion.php";

$id = $_POST["id"];
mysqli_query($conexion, "DELETE FROM cursos WHERE id = $id");
header("Location: cursos.php");

exit;
?>
