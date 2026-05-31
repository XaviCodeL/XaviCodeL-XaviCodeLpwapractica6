<?php
session_start();
require_once 'config/conexion.php';

// Redirección si ya hay una sesión activa
if (isset($_SESSION['role_id'])) {
    if ($_SESSION['role_id'] == 1) header("Location: vistas/admin/index.php");
    elseif ($_SESSION['role_id'] == 2) header("Location: vistas/gerente/index.php");
    elseif ($_SESSION['role_id'] == 3) header("Location: vistas/recepcionista/index.php");
    elseif ($_SESSION['role_id'] == 4) header("Location: vistas/cliente/index.php");
    elseif ($_SESSION['role_id'] == 5) header("Location: vistas/proveedor/index.php");
    exit();
}

$error = '';
$exito = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (!empty($name) && !empty($email) && !empty($password)) {
        
        // Validar correo existente
        $sql_check = "SELECT id FROM users WHERE email = :email";
        $stmt_check = $pdo->prepare($sql_check);
        $stmt_check->execute(['email' => $email]);
        
        if ($stmt_check->fetch()) {
            $error = "El correo electrónico ya se encuentra registrado.";
        } else {
            // Forzar rol 4 (Cliente)
            $sql_insert = "INSERT INTO users (name, email, password, role_id) VALUES (:name, :email, :password, 4)";
            $stmt_insert = $pdo->prepare($sql_insert);
            
            if ($stmt_insert->execute(['name' => $name, 'email' => $email, 'password' => $password])) {
                $exito = "¡Cuenta creada con éxito! Ya puedes iniciar sesión.";
            } else {
                $error = "Hubo un error al crear la cuenta. Inténtalo de nuevo.";
            }
        }
    } else {
        $error = "Por favor, llena todos los campos obligatorios.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Registro de Cliente - Sistema Hotel</title>
    <style>
        body { background-color: #f8f9fa; }
        .card-registro { max-width: 450px; margin-top: 60px; }
    </style>
</head>
<body>

<div class="container d-flex justify-content-center">
    <div class="card card-registro w-100 shadow-sm">
        <div class="card-header bg-success text-white text-center py-3">
            <h4 class="mb-0">Crea tu Cuenta</h4>
            <small>Regístrate para gestionar tus reservas</small>
        </div>
        <div class="card-body p-4">
            
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>

            <?php if (!empty($exito)): ?>
                <div class="alert alert-success">
                    <?php echo $exito; ?>
                    <br>
                    <a href="/sistema_hotel/login.php" class="alert-link">Ir al Login ahora</a>
                </div>
            <?php endif; ?>

            <form action="registro.php" method="POST">
                <div class="mb-3">
                    <label for="name" class="form-label">Nombre Completo:</label>
                    <input type="text" name="name" id="name" class="form-control" placeholder="Ej. Juan Pérez" required>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Correo Electrónico:</label>
                    <input type="email" name="email" id="email" class="form-control" placeholder="nombre@correo.com" required>
                </div>

                <div class="mb-4">
                    <label for="password" class="form-label">Contraseña:</label>
                    <input type="password" name="password" id="password" class="form-control" placeholder="Crea una contraseña segura" required>
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-success">Registrarse</button>
                    <a href="/sistema_hotel/login.php" class="btn btn-outline-secondary">Regresar al Login</a>
                </div>
            </form>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>