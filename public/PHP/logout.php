<?php
// =====================================================
// logout.php: cierra la sesión y vuelve a la pantalla de bienvenida.
// =====================================================

// Se activa la sesión para poder cerrarla
session_start();
// session_destroy() borra todos los datos de la sesión (usuario_id, usuario_nombre)
session_destroy();
// Volvemos a la pantalla de bienvenida
header("Location: index.html");
// exit corta la página para que no siga ejecutando código
exit;
?>
