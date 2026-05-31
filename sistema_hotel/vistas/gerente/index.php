<?php
session_start();
require_once('../../config/conexion.php');
include('../../includes/header.php'); 

// 1. Seguridad: Si no es Gerente (Rol 2), rebota al login
if (!isset($_SESSION['role_id']) || $_SESSION['role_id'] != 2) {
    header("Location: ../login.php");
    exit();
}

// --- CONSULTAS ESTRATÉGICAS PARA EL GERENTE ---

// A. Total de Ingresos (Suma de precios de reservas confirmadas)
$sql_ingresos = "SELECT SUM(total_price) AS total FROM reservations WHERE status = 'confirmada'";
$stmt_ingresos = $pdo->query($sql_ingresos);
$ingresos = $stmt_ingresos->fetch();
$total_ingresos = $ingresos['total'] ?? 0.00;

// B. Habitaciones Disponibles
$sql_disp = "SELECT COUNT(*) AS total FROM rooms WHERE status = 'disponible'";
$stmt_disp = $pdo->query($sql_disp);
$disp = $stmt_disp->fetch();
$hab_disponibles = $disp['total'];

// C. Total de Reservas registradas
$sql_res = "SELECT COUNT(*) AS total FROM reservations";
$stmt_res = $pdo->query($sql_res);
$res = $stmt_res->fetch();
$total_reservas = $res['total'];
?>

<div class="container mt-4">
    <div class="mb-4">
        <h2>Panel Corporativo (Gerencia)</h2>
        <p class="text-muted">Bienvenido, <strong><?php echo $_SESSION['user_name']; ?></strong>. Aquí tienes el balance general del hotel en tiempo real.</p>
    </div>

    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card bg-success text-white mb-3">
                <div class="card-body">
                    <h5 class="card-title">Ingresos Totales</h5>
                    <h2 class="display-4">$<?php echo number_format($total_ingresos, 2); ?></h2>
                    <p class="card-text">Monto acumulado por reservas confirmadas.</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card bg-info text-white mb-3">
                <div class="card-body">
                    <h5 class="card-title">Habitaciones Libres</h5>
                    <h2 class="display-4"><?php echo $hab_disponibles; ?></h2>
                    <p class="card-text">Habitaciones listas para recibir huéspedes.</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card bg-warning text-dark mb-3">
                <div class="card-body">
                    <h5 class="card-title">Volumen de Ventas</h5>
                    <h2 class="display-4"><?php echo $total_reservas; ?></h2>
                    <p class="card-text">Total de reservas procesadas en el sistema.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0">Accesos Directos de Supervisión</h5>
        </div>
        <div class="card-body">
            <p>Como Gerente, tienes acceso de lectura a los módulos de inventario y personal:</p>
            <div class="d-flex gap-2">
                <a href="../admin/reservaciones.php" class="btn btn-outline-primary">Auditar Reservas</a>
                </div>
        </div>
    </div>
</div>

<?php include('../../includes/footer.php'); ?>