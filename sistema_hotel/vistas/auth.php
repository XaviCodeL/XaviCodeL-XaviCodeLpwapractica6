<?php
session_start();
require_once('../config/conexion.php'); // Asegúrate de que la ruta a tu conexión sea la correcta

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // 1. Buscamos al usuario por su email
    $sql = "SELECT * FROM users WHERE email = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    // 2. Verificamos si existe y si la contraseña es correcta
    // Nota: Si estás usando contraseñas en texto plano para pruebas, usa: if ($user && $password == $user['password'])
    if ($user && password_verify($password, $user['password'])) {
        
        // Guardamos los datos esenciales en la sesión
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['role_id'] = $user['role_id']; // <-- ¡Este es el truco!

        // 3. El Cerebro del Multi-Perfil: Redirección según el rol
        // Ajusta los números de los casos según cómo tengas mapeados tus roles en la base de datos
        switch ($_SESSION['role_id']) {
            case 1: // Administrador
                header("Location: admin/index.php");
                break;
            case 2: // Gerente
                header("Location: gerente/index.php");
                break;
            case 3: // Recepcionista
                header("Location: recepcionista/index.php");
                break;
            case 4: // Cliente
                header("Location: cliente/index.php");
                break;
            default:
                // Si el rol no coincide con ninguno, lo mandamos al login de vuelta
                header("Location: login.php?error=rol_no_valido");
                break;
        }
        exit();

    } else {
        // Si las credenciales están mal
        header("Location: login.php?error=credenciales_incorrectas");
        exit();
    }
}