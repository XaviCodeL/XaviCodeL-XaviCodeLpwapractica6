<?php
session_start();
require_once('../../config/conexion.php');
include('../../includes/header.php');

// Traemos todos los usuarios
$query = $pdo->query("SELECT users.*, roles.name as role_name FROM users JOIN roles ON users.role_id = roles.id");
$usuarios = $query->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Gestión de Usuarios</h2>
    <a href="usuarios_crear.php" class="btn btn-primary">+ Nuevo Usuario</a>
</div>

<table class="table table-striped">
    <thead>
        <tr>
            <th>Nombre</th>
            <th>Email</th>
            <th>Rol</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($usuarios as $u): ?>
        <tr>
            <td><?php echo $u['name']; ?></td>
            <td><?php echo $u['email']; ?></td>
            <td><?php echo $u['role_name']; ?></td>
            <td>
                <a href="usuarios_editar.php?id=<?php echo $u['id']; ?>" class="btn btn-warning btn-sm">Editar</a>
                <a href="usuarios_borrar.php?id=<?php echo $u['id']; ?>" class="btn btn-danger btn-sm">Borrar</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php include('../../includes/footer.php'); ?>