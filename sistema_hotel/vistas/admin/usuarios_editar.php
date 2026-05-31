<?php
session_start();
require_once('../../config/conexion.php');
include('../../includes/header.php');

// 1. Obtenemos el ID desde la URL
$id = $_GET['id'];

// 2. Si enviaron el formulario, actualizamos
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $sql = "UPDATE users SET name = ?, email = ?, role_id = ? WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$_POST['name'], $_POST['email'], $_POST['role_id'], $id]);
    header("Location: usuarios.php");
    exit();
}

// 3. Cargamos los datos actuales para mostrar en el formulario
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$id]);
$user = $stmt->fetch();
?>

<h2>Editar Usuario: <?php echo $user['name']; ?></h2>
<form method="POST">
    <div class="mb-3">
        <label>Nombre</label>
        <input type="text" name="name" class="form-control" value="<?php echo $user['name']; ?>" required>
    </div>
    <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control" value="<?php echo $user['email']; ?>" required>
    </div>
    <div class="mb-3">
        <label>Rol</label>
        <select name="role_id" class="form-control">
            <?php 
            // Opcional: podrías hacer un ciclo para los roles, por ahora lo dejamos estático
            $roles = [1 => 'Admin', 2 => 'Gerente', 3 => 'Recepcionista', 4 => 'Cliente', 5 => 'Proveedor'];
            foreach($roles as $key => $value): ?>
                <option value="<?php echo $key; ?>" <?php if($user['role_id'] == $key) echo 'selected'; ?>>
                    <?php echo $value; ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <button type="submit" class="btn btn-warning">Actualizar Usuario</button>
    <a href="usuarios.php" class="btn btn-secondary">Cancelar</a>
</form>

<?php include('../../includes/footer.php'); ?>