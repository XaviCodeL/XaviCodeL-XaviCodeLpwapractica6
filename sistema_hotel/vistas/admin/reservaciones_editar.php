<?php
session_start();
require_once('../../config/conexion.php');
include('../../includes/header.php');

// 1. Verificar que venga un ID válido
if (!isset($_GET['id'])) {
    header("Location: reservaciones.php");
    exit();
}

$id = $_GET['id'];

// 2. Procesar la actualización cuando se envía el formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $status = $_POST['status'];
    $room_id = $_POST['room_id'];

    // Actualizar el estado de la reserva
    $sql = "UPDATE reservations SET status = ? WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$status, $id]);

    // ¡La lógica del negocio!
    // Si la reserva se cancela, liberamos la habitación. Si se confirma, la ocupamos.
    if ($status == 'cancelada') {
        $sql_room = "UPDATE rooms SET status = 'disponible' WHERE id = ?";
    } else {
        $sql_room = "UPDATE rooms SET status = 'ocupada' WHERE id = ?";
    }
    
    $stmt_room = $pdo->prepare($sql_room);
    $stmt_room->execute([$room_id]);

    header("Location: reservaciones.php"); // O reservaciones.php según tu archivo
    echo "<script>window.location.href='reservaciones.php';</script>";
    exit();
}

// 3. Traer los datos de la reserva actual para mostrarlos en el formulario
$sql = "SELECT r.*, u.name AS cliente_nombre, rm.number AS habitacion_numero 
        FROM reservations r
        JOIN users u ON r.user_id = u.id
        JOIN rooms rm ON r.room_id = rm.id
        WHERE r.id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$id]);
$reserva = $stmt->fetch();

if (!$reserva) {
    echo "Reserva no encontrada.";
    exit();
}
?>

<h2>Editar Estado de Reserva</h2>
<div class="card mb-4">
    <div class="card-body">
        <h5>Detalles de la Reserva</h5>
        <p><strong>Cliente:</strong> <?php echo $reserva['cliente_nombre']; ?></p>
        <p><strong>Habitación:</strong> Hab. <?php echo $reserva['habitacion_numero']; ?></p>
        <p><strong>Fechas:</strong> <?php echo $reserva['check_in']; ?> al <?php echo $reserva['check_out']; ?></p>
        <p><strong>Total:</strong> $<?php echo $reserva['total_price']; ?></p>
    </div>
</div>

<form method="POST">
    <input type="hidden" name="room_id" value="<?php echo $reserva['room_id']; ?>">

    <div class="mb-3">
        <label class="form-label">Estado de la Reserva</label>
        <select name="status" class="form-control">
            <option value="pendiente" <?php echo ($reserva['status'] == 'pendiente') ? 'selected' : ''; ?>>Pendiente</option>
            <option value="confirmada" <?php echo ($reserva['status'] == 'confirmada') ? 'selected' : ''; ?>>Confirmada</option>
            <option value="cancelada" <?php echo ($reserva['status'] == 'cancelada') ? 'selected' : ''; ?>>Cancelar Reserva (Liberar Habitación)</option>
        </select>
    </div>

    <button type="submit" class="btn btn-primary">Guardar Cambios</button>
    <a href="reservaciones.php" class="btn btn-secondary">Volver</a>
</form>

<?php include('../../includes/footer.php'); ?>