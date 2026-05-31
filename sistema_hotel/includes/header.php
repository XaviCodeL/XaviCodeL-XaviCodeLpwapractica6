<?php
// Nos aseguramos de que la sesión esté activa para leer el rol
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Definimos el rol actual (si no existe, queda vacío)
$rol_actual = $_SESSION['role_id'] ?? null;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Sistema Hotel</title>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="#">Mi Hotel</a>
        <div class="navbar-nav me-auto">
            
            <?php if ($rol_actual == 1): // ADMINISTRADOR ?>
                <a class="nav-link" href="/sistema_hotel/vistas/admin/index.php">Inicio</a>
                <a class="nav-link" href="/sistema_hotel/vistas/admin/usuarios.php">Usuarios</a>
                <a class="nav-link" href="/sistema_hotel/vistas/admin/habitaciones.php">Habitaciones</a>
                <a class="nav-link" href="/sistema_hotel/vistas/admin/reservaciones.php">Reservas</a>
                <a class="nav-link" href="/sistema_hotel/vistas/admin/suministros.php">Inventario</a> <?php elseif ($rol_actual == 2): // GERENTE ?>
                <a class="nav-link" href="/sistema_hotel/vistas/gerente/index.php">Dashboard</a>
                <a class="nav-link" href="/sistema_hotel/vistas/admin/reservaciones.php">Auditar Reservas</a>
                <a class="nav-link" href="/sistema_hotel/vistas/admin/suministros.php">Ver Inventario</a> <?php elseif ($rol_actual == 3): // RECEPCIONISTA ?>
                <a class="nav-link" href="/sistema_hotel/vistas/recepcionista/index.php">Panel Recepción</a>

            <?php elseif ($rol_actual == 4): // CLIENTE ?>
                <a class="nav-link" href="/sistema_hotel/vistas/cliente/index.php">Mis Reservas</a>

            <?php elseif ($rol_actual == 5): // PROVEEDOR ?>
                <a class="nav-link" href="/sistema_hotel/vistas/proveedor/index.php">Suministros</a>
            <?php endif; ?>

        </div>
        
        <div class="d-flex">
            <?php if (isset($_SESSION['user_id'])): ?>
                <span class="navbar-text text-light me-3">Hola, <?php echo $_SESSION['user_name']; ?></span>
                <a href="/sistema_hotel/logout.php" class="btn btn-outline-danger btn-sm">Cerrar Sesión</a>
            <?php endif; ?>
        </div>
    </div>
</nav>
<div class="container">