<?php
session_start();
require_once('../../config/conexion.php');
include('../../includes/header.php'); 

// 1. Seguridad: Si no es Recepcionista (Rol 3), rebota al login
if (!isset($_SESSION['role_id']) || $_SESSION['role_id'] != 3) {
    header("Location: ../login.php");
    exit();
}

// 2. Traer TODAS las reservas del hotel para que el recepcionista las controle
$sql = "SELECT r.*, u.name AS cliente_nombre, rm.number AS habitacion_numero, rm.type AS habitacion_tipo 
        FROM reservations r
        JOIN users u ON r.user_id = u.id
        JOIN rooms rm ON r.room_id = rm.id
        ORDER BY r.check_in ASC";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$reservas_generales = $stmt->fetchAll();
?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2>Panel de Recepción</h2>
            <p class="text-muted">Bienvenido, <strong><?php echo $_SESSION['user_name']; ?></strong>. Gestión diaria de huéspedes.</p>
        </div>
        <a href="../admin/reservaciones_crear.php" class="btn btn-success">+ Registrar Huésped</a>
    </div>

    <div class="card">
        <div class="card-header bg-secondary text-white">
            <h5 class="mb-0">Control de Entradas y Salidas</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Cliente</th>
                            <th>Habitación</th>
                            <th>Tipo</th>
                            <th>Check-In</th>
                            <th>Check-Out</th>
                            <th>Total</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($reservas_generales) > 0): ?>
                            <?php foreach ($reservas_generales as $r): ?>
                                <tr>
                                    <td><strong><?php echo $r['cliente_nombre']; ?></strong></td>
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
                                    <td>
                                        <a href="../admin/reservaciones_editar.php?id=<?php echo $r['id']; ?>" class="btn btn-sm btn-primary">Gestionar</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8" class="text-center py-4 text-muted">No hay ocupaciones ni reservas registradas hoy.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include('../../includes/footer.php'); ?>