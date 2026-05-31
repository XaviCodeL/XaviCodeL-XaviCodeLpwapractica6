<?php
session_start();
require_once('../../config/conexion.php');
include('../../includes/header.php');

// Seguridad: Si no es cliente (Rol 4), al login
if (!isset($_SESSION['role_id']) || $_SESSION['role_id'] != 4) {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Procesar el formulario cuando el cliente hace clic en "Confirmar Reserva"
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $room_id = $_POST['room_id'];
    $check_in = $_POST['check_in'];
    $check_out = $_POST['check_out'];
    
    // De momento, fijamos un precio base o puedes jalarlo de la BD. 
    // Para mantenerlo simple y compatible con tu tabla, le pondremos un estimado de $150.00
    $total_price = 150.00; 
    $status = 'pendiente'; // Toda reserva de cliente nace en "pendiente" hasta que el recepcionista la apruebe

    $sql_insert = "INSERT INTO reservations (user_id, room_id, check_in, check_out, total_price, status, created_at) 
                   VALUES (?, ?, ?, ?, ?, ?, NOW())";
    $stmt_insert = $pdo->prepare($sql_insert);
    
    if ($stmt_insert->execute([$user_id, $room_id, $check_in, $check_out, $total_price, $status])) {
        // Redireccionamos a su panel con un mensaje de éxito
        header("Location: index.php?msg=reserva_ok");
        exit();
    } else {
        $error = "Hubo un error al procesar tu solicitud. Inténtalo de nuevo.";
    }
}

// Traer SOLO las habitaciones que estén disponibles en el hotel
$sql_rooms = "SELECT * FROM rooms WHERE status = 'disponible'";
$stmt_rooms = $pdo->query($sql_rooms);
$habitaciones_libres = $stmt_rooms->fetchAll();
?>

<div class="container mt-4" style="max-width: 600px;">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Solicitar Nueva Reservación</h4>
        </div>
        <div class="card-body">
            <?php if (isset($error)): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>

            <form action="reservar.php" method="POST">
                
                <div class="mb-3">
                    <label for="room_id" class="form-label">Selecciona tu Habitación:</label>
                    <select name="room_id" id="room_id" class="form-select" required>
                        <option value="">-- Selecciona una opción --</option>
                        <?php foreach ($habitaciones_libres as $hab): ?>
                            <option value="<?php echo $hab['id']; ?>">
                                Habitación <?php echo $hab['number']; ?> - <?php echo $hab['type']; ?> ($<?php echo $hab['price'] ?? 'Tarifa Base'; ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="check_in" class="form-label">Fecha de Entrada (Check-In):</label>
                    <input type="date" name="check_in" id="check_in" class="form-control" required min="<?php echo date('Y-m-d'); ?>">
                </div>

                <div class="mb-3">
                    <label for="check_out" class="form-label">Fecha de Salida (Check-Out):</label>
                    <input type="date" name="check_out" id="check_out" class="form-control" required min="<?php echo date('Y-m-d'); ?>">
                </div>

                <div class="d-grid gap-2 mt-4">
                    <button type="submit" class="btn btn-success">Confirmar Reservación</button>
                    <a href="index.php" class="btn btn-outline-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include('../../includes/footer.php'); ?>