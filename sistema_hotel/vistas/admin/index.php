<?php
session_start();
// Validamos que sea el Admin (role_id = 1)
if (!isset($_SESSION['role_id']) || $_SESSION['role_id'] != 1) {
    header("Location: ../../login.php");
    exit();
}

include('../../includes/header.php');
?>

<div class="p-5 mb-4 bg-light rounded-3">
    <div class="container-fluid py-5">
        <h1 class="display-5 fw-bold">Bienvenido, Administrador</h1>
        <p class="col-md-8 fs-4">Desde aquí puedes gestionar usuarios, habitaciones y reportes del sistema.</p>
        <hr>
        <a href="/sistema_hotel/vistas/admin/usuarios.php" class="btn btn-primary btn-lg">Gestionar Usuarios</a>
        <a href="/sistema_hotel/vistas/admin/reservaciones.php" class="btn btn-success btn-lg">Ver Reservas</a>
    </div>
</div>

<?php include('../../includes/footer.php'); ?>