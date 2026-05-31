<?php
session_start();
require_once('../../config/conexion.php');
include('../../includes/header.php');

// Consulta con JOIN para traer el nombre del usuario y el número de habitación
$sql = "SELECT r.*, u.name AS cliente_nombre, rm.number AS habitacion_numero 
        FROM reservations r
        JOIN users u ON r.user_id = u.id
        JOIN rooms rm ON r.room_id = rm.id
        ORDER BY r.created_at DESC";

$query = $pdo->query($sql);
$reservas = $query->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Gestión de Reservas</h2>
    <a href="reservaciones_crear.php" class="btn btn-primary">+ Nueva Reserva</a>
</div>

<table class="table table-striped">
    <thead>
        <tr>
            <th>Cliente</th>
            <th>Habitación</th>
            <th>Entrada (Check-In)</th>
            <th>Salida (Check-Out)</th>
            <th>Precio Total</th>
            <th>Estado</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($reservas as $res): ?>
        <tr>
            <td><?php echo $res['cliente_nombre']; ?></td>
            <td>Hab. <?php echo $res['habitacion_numero']; ?></td>
            <td><?php echo $res['check_in']; ?></td>
            <td><?php echo $res['check_out']; ?></td>
            <td>$<?php echo $res['total_price']; ?></td>
            <td>
                <?php if ($res['status'] == 'pendiente'): ?>
                    <span class="badge bg-warning text-dark">Pendiente</span>
                <?php elseif ($res['status'] == 'confirmada'): ?>
                    <span class="badge bg-success">Confirmada</span>
                <?php else: ?>
                    <span class="badge bg-danger">Cancelada</span>
                <?php endif; ?>
            </td>
            <td>
                <a href="reservaciones_editar.php?id=<?php echo $res['id']; ?>" class="btn btn-warning btn-sm">Editar</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php include('../../includes/footer.php'); ?>