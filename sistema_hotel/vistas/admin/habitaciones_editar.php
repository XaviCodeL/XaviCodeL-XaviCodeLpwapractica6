<?php
session_start();
require_once('../../config/conexion.php');
include('../../includes/header.php');

// 1. Obtenemos el ID de la habitación
$id = $_GET['id'];

// 2. Si enviaron el formulario, actualizamos
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $sql = "UPDATE rooms SET number = ?, type = ?, price = ?, status = ? WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$_POST['number'], $_POST['type'], $_POST['price'], $_POST['status'], $id]);
    
    header("Location: habitaciones.php");
    exit();
}

// 3. Cargamos los datos actuales
$stmt = $pdo->prepare("SELECT * FROM rooms WHERE id = ?");
$stmt->execute([$id]);
$room = $stmt->fetch();
?>

<h2>Editar Habitación: <?php echo $room['number']; ?></h2>
<form method="POST">
    <div class="mb-3">
        <label>Número de Habitación</label>
        <input type="text" name="number" class="form-control" value="<?php echo $room['number']; ?>" required>
    </div>
    <div class="mb-3">
        <label>Tipo</label>
        <select name="type" class="form-control">
            <option value="Simple" <?php if($room['type'] == 'Simple') echo 'selected'; ?>>Simple</option>
            <option value="Doble" <?php if($room['type'] == 'Doble') echo 'selected'; ?>>Doble</option>
            <option value="Suite" <?php if($room['type'] == 'Suite') echo 'selected'; ?>>Suite</option>
        </select>
    </div>
    <div class="mb-3">
        <label>Precio</label>
        <input type="number" step="0.01" name="price" class="form-control" value="<?php echo $room['price']; ?>" required>
    </div>
    <div class="mb-3">
        <label>Estado</label>
        <select name="status" class="form-control">
            <option value="disponible" <?php if($room['status'] == 'disponible') echo 'selected'; ?>>Disponible</option>
            <option value="ocupada" <?php if($room['status'] == 'ocupada') echo 'selected'; ?>>Ocupada</option>
        </select>
    </div>
    <button type="submit" class="btn btn-warning">Actualizar Habitación</button>
    <a href="habitaciones.php" class="btn btn-secondary">Cancelar</a>
</form>

<?php include('../../includes/footer.php'); ?>