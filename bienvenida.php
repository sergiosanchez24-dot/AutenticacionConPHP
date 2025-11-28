<?php
// Iniciamos la sesión para poder verificar si el usuario está autenticado.
session_start();

// Comprobamos si la variable de sesión 'autenticado' NO está establecida o NO es TRUE.
if (!isset($_SESSION['autenticado']) || $_SESSION['autenticado'] !== true) {
    
    // Si no está autenticado, redirigimos inmediatamente a la página de "no tienes permisos".
    header("Location: permisos.php");
    exit; // Detenemos la ejecución para asegurar la redirección.
}

// Obtenemos el nombre de usuario almacenado en la sesión.
$nombre_usuario = $_SESSION['username'];

// Obtenemos la hora actual para personalizar el mensaje.
date_default_timezone_set('Europe/Madrid');
$hora_actual = date('H:i:s');

// Mensaje de bienvenida condicional.
$mensaje_bienvenida = (date('H') < 12) ? "¡Que tengas un excelente día de trabajo!" : "¡Bienvenido de vuelta, es un placer verte!";

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Bienvenida - Área Privada</title>
    <link rel="stylesheet" href="css/styles.css"> 
</head>
<body class="welcome-page">
    <div class="welcome-box">
        <h1>¡Hola, <?php echo htmlspecialchars($nombre_usuario); ?>!</h1>
        
        <p><strong>Mensaje del Sistema:</strong> <?php echo $mensaje_bienvenida; ?></p>
        
        <div class="details">
            <p>Son las <strong><?php echo $hora_actual; ?></strong> en este momento.</p>
        </div>
        
        <a href="logout.php" class="logout-link">Cerrar Sesión (Logout)</a>
    </div>
</body>
</html>