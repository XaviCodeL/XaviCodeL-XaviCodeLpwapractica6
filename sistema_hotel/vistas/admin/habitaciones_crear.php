<?php
session_start();
require_once('../../config/conexion.php');
include('../../includes/header.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $sql = "INSERT INTO rooms (number, type, price, status) VALUES (?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$_POST['number'], $_POST['type'], $_POST['price'], $_POST['status']]);
    
    header("Location: habitaciones.php");
    exit();
}
?>

<h2>Nueva Habitación</h2>
<form method="POST">
    <div class="mb-3">
        <label>Número de Habitación</label>
        <input type="text" name="number" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Tipo</label>
        <select name="type" class="form-control">
            <option value="Simple">Simple</option>
            <option value="Doble">Doble</option>
            <option value="Suite">Suite</option>
        </select>
    </div>
    <div class="mb-3">
        <label>Precio por Noche</label>
        <input type="number" step="0.01" name="price" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Estado Inicial</label>
        <select name="status" class="form-control">
            <option value="disponible">Disponible</option>
            <option value="ocupada">Ocupada</option>
        </select>
    </div>
    <button type="submit" class="btn btn-success">Guardar Habitación</button>
    <a href="habitaciones.php" class="btn btn-secondary">Cancelar</a>
</form>

<?php include('../../includes/footer.php'); ?>