<?php
session_start();
require_once('../../config/conexion.php');
include('../../includes/header.php'); // Asegúrate de que la ruta al header sea correcta

// Seguridad: Si no es cliente (Rol 4), lo mandamos al login
if (!isset($_SESSION['role_id']) || $_SESSION['role_id'] != 4) {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Traer SOLO las reservas que le pertenecen a este cliente conectado
$sql = "SELECT r.*, rm.number AS habitacion_numero, rm.type AS habitacion_tipo 
        FROM reservations r
        JOIN rooms rm ON r.room_id = rm.id
        WHERE r.user_id = ?
        ORDER BY r.created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute([$user_id]);
$mis_reservas = $stmt->fetchAll();
?>

<div class="container mt-4">
    <div class="jumbotron bg-light p-4 rounded mb-4">
        <h2>¡Bienvenido, <?php echo $_SESSION['user_name']; ?>!</h2>
        <p class="lead">Este es tu panel personal. Aquí puedes revisar el estado de tus estadías en nuestro hotel.</p>
    </div>

    <?php if (isset($_GET['msg']) && $_GET['msg'] == 'reserva_ok'): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <strong>¡Excelente!</strong> Tu reservación ha sido enviada con éxito y está pendiente de aprobación por recepción.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">Mis Reservas Históricas</h4>
        <a href="reservar.php" class="btn btn-success">+ Solicitar Nueva Reserva</a>
    </div>

    <div class="table-responsive">
        <table class="table table-striped table-bordered mt-2">
            <thead class="table-dark">
                <tr>
                    <th>Habitación</th>
                    <th>Tipo</th>
                    <th>Entrada (Check-In)</th>
                    <th>Salida (Check-Out)</th>
                    <th>Precio Pagado</th>
                    <th>Estado</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($mis_reservas) > 0): ?>
                    <?php foreach ($mis_reservas as $r): ?>
                        <tr>
                            <td>Hab. <?php echo $r['habitacion_numero']; ?></td>
                            <td><?php echo $r['habitacion_tipo']; ?></td>
                            <td><?php echo $r['check_in']; ?></td>
                            <td><?php echo $r['check_out']; ?></td>
                            <td>$<?php echo $r['total_price']; ?></td>
                            <td>
                                <?php if ($r['status'] == 'confirmada'): ?>
                                    <span class="badge bg-success">Confirmada</span>
                                <?php elseif ($r['status'] == 'pendiente'): ?>
                                    <span class="badge bg-warning text-dark">Pendiente</span>
                                <?php else: ?>
                                    <span class="badge bg-danger">Cancelada</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="text-center text-muted py-3">Aún no tienes ninguna reservación registrada con nosotros.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include('../../includes/footer.php'); ?>