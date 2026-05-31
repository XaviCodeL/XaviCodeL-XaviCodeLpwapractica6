<?php
session_start();
require_once 'config/conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Buscamos al usuario en la BD con tu método original (Texto plano)
    $sql = "SELECT * FROM users WHERE email = :email AND password = :password";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['email' => $email, 'password' => $password]);
    $user = $stmt->fetch();

    if ($user) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name']; // Guardamos el nombre para los saludos
        $_SESSION['role_id'] = $user['role_id'];

        // Redirección completa según el rol de tu BD
        if ($user['role_id'] == 1) {
            header("Location: vistas/admin/index.php");
        } elseif ($user['role_id'] == 2) {
            header("Location: vistas/gerente/index.php");
        } elseif ($user['role_id'] == 3) {
            header("Location: vistas/recepcionista/index.php");
        } elseif ($user['role_id'] == 4) {
            header("Location: vistas/cliente/index.php");
        } elseif ($user['role_id'] == 5) { // <-- ¡Agregamos al Proveedor aquí!
            header("Location: vistas/proveedor/index.php");
        } else {
            // Si tiene un rol que no conocemos
            header("Location: vistas/login.php?error=rol_desconocido");
        }
        exit(); // Detenemos la ejecución para que la redirección funcione limpio
        
    } else {
        // Redirige de vuelta al login avisando el error en la URL
        header("Location: vistas/login.php?error=credenciales_incorrectas");
        exit();
    }
}
?>