<?php
session_start();

// 1. Vaciamos todas las variables de la sesión ($_SESSION['user_id'], etc.)
$_SESSION = array();

// 2. Si se desea destruir la cookie de sesión del navegador, la borramos
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// 3. Destruimos la sesión por completo en el servidor
session_destroy();

// 4. Lo mandamos patitas a la calle (al formulario de login)
header("Location: login.php");
exit();
?>