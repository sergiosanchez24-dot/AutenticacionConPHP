<?php
// Iniciamos la sesión para poder acceder a los datos de la sesión actual.
session_start();

// Destruimos todas las variables de sesión. 
$_SESSION = array();

// Si se está utilizando cookies de sesión, también la eliminamos.
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Finalmente, destruimos la sesión por completo en el servidor.
session_destroy();

// Redirigimos al usuario a la página de login.
header("Location: login.php");
exit; // Terminamos la ejecución.
?>