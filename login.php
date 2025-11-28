<?php
// Incluimos el manejo de sesiones para poder trabajar con la variable superglobal $_SESSION.
session_start();

// Definimos nuestra lista de usuarios válidos, simulando una base de datos.
$usuarios_validos = [
    "admin" => "1234",
    "usuario" => "abcd",
];

// Verificamos si se ha enviado el formulario por el método POST.
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Filtramos y obtenemos el usuario y la contraseña del formulario.
    $usuario = filter_input(INPUT_POST, 'username', FILTER_SANITIZE_STRING);
    $contrasena = filter_input(INPUT_POST, 'password', FILTER_SANITIZE_STRING);

    // Verificamos que el usuario exista en nuestro array predefinido y que la contraseña coincida.
    if (isset($usuarios_validos[$usuario]) && $usuarios_validos[$usuario] === $contrasena) {
        
        // ¡Autenticación exitosa! Asignamos el nombre de usuario a una variable de sesión.
        $_SESSION['autenticado'] = true;
        $_SESSION['username'] = $usuario;

        // Redirigimos al usuario a la página de bienvenida.
        header("Location: bienvenida.php");
        exit; // Terminamos la ejecución después de un header Location.
    
    } else {
        
        // Autenticación fallida. Establecemos un mensaje de error.
        $error_mensaje = "Usuario o contraseña incorrectos. Por favor, inténtalo de nuevo.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login de Usuario</title>
    <link rel="stylesheet" href="css/styles.css"> 
</head>
<body class="login-page">
    <div class="login-container">
        <h2>Inicio de Sesión</h2>
        
        <?php if (isset($error_mensaje)): ?>
            <p class="error"><?php echo $error_mensaje; ?></p>
        <?php endif; ?>
        
        <form action="login.php" method="POST">
            <div>
                <label for="username">Usuario:</label>
                <input type="text" id="username" name="username" required>
            </div>
            <div>
                <label for="password">Contraseña:</label>
                <input type="password" id="password" name="password" required>
            </div>
            <button type="submit">Entrar</button>
        </form>

        <div class="credentials-info">
            <h4>Credenciales de Prueba:</h4>
            <?php foreach ($usuarios_validos as $user => $pass): ?>
                <p><strong>Usuario:</strong> <?php echo htmlspecialchars($user); ?> | <strong>Contraseña:</strong> <?php echo htmlspecialchars($pass); ?></p>
            <?php endforeach; ?>
        </div>
    </div>
</body>
</html>