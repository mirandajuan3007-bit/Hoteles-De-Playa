<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

session_unset();
session_destroy();

// El carrito pertenece a la sesion: al cerrarla se borra la cookie para que
// el siguiente usuario de este navegador no vea las habitaciones del anterior.
setcookie("carrito", "", time() - 3600, "/");

header("Location: ../index.php");
exit;
