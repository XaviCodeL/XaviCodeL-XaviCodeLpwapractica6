<?php
session_start();
require_once('../../config/conexion.php');
include('../../includes/header.php');

// Si el formulario fue enviado
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $sql = "INSERT INTO users (name, email, password, role_id) VALUES (?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$_POST['name'], $_POST['email'], $_POST['password'], $_POST['role_id']]);
    
    // Redirigir de vuelta al listado
    header("Location: usuarios.php");
    exit();
}
?>

<h2>Nuevo Usuario</h2>
<form method="POST">
    <div class="mb-3">
        <label>Nombre</label>
        <input type="text" name="name" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Contraseña</label>
        <input type="password" name="password" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Rol</label>
        <select name="role_id" class="form-control">
            <option value="1">Administrador</option>
            <option value="2">Gerente</option>
            <option value="3">Recepcionista</option>
            <option value="4">Cliente</option>
            <option value="5">Proveedor</option>
        </select>
    </div>
    <button type="submit" class="btn btn-success">Guardar Usuario</button>
    <a href="usuarios.php" class="btn btn-secondary">Cancelar</a>
</form>

<?php include('../../includes/footer.php'); ?>