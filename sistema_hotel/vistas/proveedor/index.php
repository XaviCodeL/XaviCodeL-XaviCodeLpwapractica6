<?php
session_start();
require_once('../../config/conexion.php');
include('../../includes/header.php'); 

// 1. Seguridad: Si no es Proveedor (Rol 5), rebota al login
// Nota: Ajusta el número (5) si en tu base de datos el rol proveedor tiene otro ID
if (!isset($_SESSION['role_id']) || $_SESSION['role_id'] != 5) {
    header("Location: ../login.php");
    exit();
}

// 2. Traer los suministros o insumos que surte este proveedor
// NOTA: Asumiendo que tu tabla 'supplies' tiene un campo para el proveedor (ej. provider_id o user_id)
// Si aún no los tienes vinculados, traemos la lista general de stock para que la supervise.
$sql_supplies = "SELECT * FROM supplies ORDER BY stock ASC";
$stmt_supplies = $pdo->query($sql_supplies);
$suministros = $stmt_supplies->fetchAll();
?>

<div class="container mt-4">
    <div class="jumbotron bg-light p-4 rounded mb-4 border-start border-primary border-5">
        <h2>Panel de Abastecimiento (Proveedor)</h2>
        <p class="lead mb-0">Bienvenido, <strong><?php echo $_SESSION['user_name']; ?></strong>. Portal de gestión de inventario y suministros.</p>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="card shadow-sm">
                <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Estado de Suministros en el Hotel</h5>
                    <span class="badge bg-warning text-dark">Monitoreo de Stock</span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>ID</th>
                                    <th>Insumo / Producto</th>
                                    <th>Descripción</th>
                                    <th>Stock Actual</th>
                                    <th>Estado</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (count($suministros) > 0): ?>
                                    <?php foreach ($suministros as $s): ?>
                                        <tr>
                                            <td>#<?php echo $s['id']; ?></td>
                                            <td><strong><?php echo $s['name']; ?></strong></td>
                                            <td><?php echo $s['description'] ?? 'Sin descripción'; ?></td>
                                            <td><?php echo $s['stock']; ?> unidades</td>
                                            <td>
                                                <?php if ($s['stock'] <= 5): ?>
                                                    <span class="badge bg-danger">Stock Crítico (Surtir Ya)</span>
                                                <?php elseif ($s['stock'] <= 15): ?>
                                                    <span class="badge bg-warning text-dark">Stock Bajo</span>
                                                <?php else: ?>
                                                    <span class="badge bg-success">Abastecido</span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="5" class="text-center py-4 text-muted">No hay insumos registrados en la tabla 'supplies' todavía.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include('../../includes/footer.php'); ?>