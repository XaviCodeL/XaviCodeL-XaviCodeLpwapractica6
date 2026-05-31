<?php
session_start();
require_once('../../config/conexion.php');
include('../../includes/header.php');

// 1. Procesar el formulario cuando se envía
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_POST['user_id'];
    $room_id = $_POST['room_id'];
    $check_in = $_POST['check_in'];
    $check_out = $_POST['check_out'];
    $total_price = $_POST['total_price'];
    $status = 'confirmada'; // La creamos como confirmada por defecto

    // Insertar la reserva
    $sql = "INSERT INTO reservations (user_id, room_id, check_in, check_out, total_price, status) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$user_id, $room_id, $check_in, $check_out, $total_price, $status]);

    // ¡La magia! Actualizar el estado de la habitación a 'ocupada'
    $sql_room = "UPDATE rooms SET status = 'ocupada' WHERE id = ?";
    $stmt_room = $pdo->prepare($sql_room);
    $stmt_room->execute([$room_id]);

    header("Location: reservaciones.php");
    exit();
}

// 2. Traer los usuarios (clientes) para el menú desplegable
$clientes = $pdo->query("SELECT id, name FROM users WHERE role_id = (SELECT id FROM roles WHERE name = 'cliente' LIMIT 1) OR role_id = 2")->fetchAll(); 
// Nota: Si no tienes tabla roles avanzada, un "SELECT id, name FROM users" sirve para la prueba.

// 3. Traer SOLO las habitaciones DISPONIBLES
$habitaciones_libres = $pdo->query("SELECT id, number, type, price FROM rooms WHERE status = 'disponible'")->fetchAll();
?>

<h2>Crear Nueva Reserva</h2>
<form method="POST">
    <div class="mb-3">
        <label>Seleccionar Cliente</label>
        <select name="user_id" class="form-control" required>
            <option value="">-- Seleccione un cliente --</option>
            <?php foreach ($clientes as $c): ?>
                <option value="<?php echo $c['id']; ?>"><?php echo $c['name']; ?></option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="mb-3">
        <label>Seleccionar Habitación (Solo Disponibles)</label>
        <select name="room_id" class="form-control" required>
            <option value="">-- Seleccione una habitación --</option>
            <?php foreach ($habitaciones_libres as $h): ?>
                <option value="<?php echo $h['id']; ?>">
                    Hab. <?php echo $h['number']; ?> - <?php echo $h['type']; ?> ($<?php echo $h['price']; ?>/noche)
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="row">
        <div class="col-md-6 mb-3">
            <label>Fecha de Entrada (Check-In)</label>
            <input type="date" name="check_in" class="form-control" required>
        </div>
        <div class="col-md-6 mb-3">
            <label>Fecha de Salida (Check-Out)</label>
            <input type="date" name="check_out" class="form-control" required>
        </div>
    </div>

    <div class="mb-3">
        <label>Precio Total ($)</label>
        <input type="number" step="0.01" name="total_price" class="form-control" placeholder="Ej: 150.00" required>
    </div>

    <button type="submit" class="btn btn-success">Confirmar Reserva</button>
    <a href="reservaciones.php" class="btn btn-secondary">Cancelar</a>
</form>

<?php include('../../includes/footer.php'); ?>