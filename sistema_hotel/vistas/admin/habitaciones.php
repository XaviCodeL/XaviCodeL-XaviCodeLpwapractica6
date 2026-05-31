<?php
session_start();
require_once('../../config/conexion.php');
include('../../includes/header.php');

// Traemos todas las habitaciones
$query = $pdo->query("SELECT * FROM rooms");
$habitaciones = $query->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Gestión de Habitaciones</h2>
    <a href="habitaciones_crear.php" class="btn btn-primary">+ Nueva Habitación</a>
</div>

<table class="table table-striped">
    <thead>
        <tr>
            <th>Número</th>
            <th>Tipo</th>
            <th>Precio</th>
            <th>Estado</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($habitaciones as $h): ?>
        <tr>
            <td><?php echo $h['number']; ?></td>
            <td><?php echo $h['type']; ?></td>
            <td>$<?php echo $h['price']; ?></td>
            <td><?php echo $h['status']; ?></td>
            <td>
                <a href="habitaciones_editar.php?id=<?php echo $h['id']; ?>" class="btn btn-warning btn-sm">Editar</a>
                <a href="habitaciones_borrar.php?id=<?php echo $h['id']; ?>" class="btn btn-danger btn-sm">Borrar</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php include('../../includes/footer.php'); ?>