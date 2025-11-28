Servicio de Autenticación con Sesiones en PHP

Este proyecto implementa un servicio básico de autenticación de usuarios utilizando PHP y el manejo de sesiones, tal como se especifica en la actividad evaluable RA4. AEE.

Requisitos de la Aplicación

El sistema cumple con los siguientes puntos:

Validación de Credenciales: Utiliza un array predefinido en PHP para simular la lista de usuarios.

Manejo de Sesiones: Implementa las funciones nativas de PHP (session_start(), $_SESSION, session_destroy()) para mantener el estado del usuario.

Redirecciones: Emplea la función header() para controlar el flujo entre páginas y proteger el acceso.

Estructura del Proyecto

El proyecto se presenta con la siguiente jerarquía de archivos y directorios:

tu_proyecto css/ styles.css login.php bienvenida.php permisos.php logout.php README.md

Usuarios de Prueba

Para la evaluación del sistema, se han definido los siguientes usuarios y contraseñas válidos:

Usuario: admin | Contraseña: 1234 Usuario: usuario | Contraseña: abcd Usuario: profesor | Contraseña: php10

Instrucciones de Uso

Para ejecutar esta aplicación, se necesita un entorno de servidor web compatible con PHP (como XAMPP, Laragon, o un servidor LAMP/LEMP).

Configuración: Coloque todos los archivos y la carpeta css dentro del directorio raíz de su servidor web.

Acceso: Abra su navegador y navegue a la página de inicio de sesión: http://localhost/nombre_del_proyecto/login.php.

Funcionalidad:

Ingrese las credenciales de prueba proporcionadas.

Si la autenticación es correcta, será redirigido a bienvenida.php.

Si intenta acceder a bienvenida.php sin iniciar sesión, será redirigido a permisos.php.

Use el enlace "Cerrar Sesión" para finalizar la sesión y volver al login.php.