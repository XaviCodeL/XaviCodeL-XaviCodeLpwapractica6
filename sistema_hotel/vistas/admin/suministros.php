<?php
session_start();
require_once('../../config/conexion.php');
include('../../includes/header.php');

// Seguridad: Solo el Administrador (1) o el Gerente (2) pueden entrar a esta gestión
if (!isset($_SESSION['role_id']) || ($_SESSION['role_id'] != 1 && $_SESSION['role_id'] != 2)) {
    header("Location: ../login.php");
    exit();
}

$es_admin = ($_SESSION['role_id'] == 1);

// 1. PROCESAR REGISTRO DE NUEVO SUMINISTRO (Solo Admin puede insertar)
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['crear_suministro']) && $es_admin) {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $stock = intval($_POST['stock']);

    $sql_insert = "INSERT INTO supplies (name, description, stock) VALUES (?, ?, ?)";
    $stmt_insert = $pdo->prepare($sql_insert);
    
    if ($stmt_insert->execute([$name, $description, $stock])) {
        header("Location: suministros.php?msg=creado");
        exit();
    }
}

// 2. PROCESAR ACCIÓN DE ELIMINAR (Solo Admin)
if (isset($_GET['eliminar']) && $es_admin) {
    $id_eliminar = intval($_GET['eliminar']);
    $sql_delete = "DELETE FROM supplies WHERE id = ?";
    $stmt_delete = $pdo->prepare($sql_delete);
    $stmt_delete->execute([$id_eliminar]);
    header("Location: suministros.php?msg=eliminado");
    exit();
}

// 3. CONSULTAR TODOS LOS SUMINISTROS EXISTENTES
$sql_supplies = "SELECT * FROM supplies ORDER BY name ASC";
$stmt_supplies = $pdo->query($sql_supplies);
$items = $stmt_supplies->fetchAll();
?>

<div class="container mt-4">
    <h2>Control de Inventario y Suministros</h2>
    <p class="text-muted">Visualización y reabastecimiento de insumos hoteleros.</p>

    <?php if (isset($_GET['msg'])): ?>
        <?php if ($_GET['msg'] == 'creado'): ?>
            <div class="alert alert-success">Suministro registrado correctamente en el inventario.</div>
        <?php elseif ($_GET['msg'] == 'eliminado'): ?>
            <div class="alert alert-danger">Suministro removido de los registros.</div>
        <?php endif; ?>
    <?php endif; ?>

    <div class="row">
        <?php if ($es_admin): ?>
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm">
                <div class="card-header bg-dark text-white">
                    <h5 class="mb-0">Agregar Insumo</h5>
                </div>
                <div class="card-body">
                    <form action="suministros.php" method="POST">
                        <input type="hidden" name="crear_suministro" value="1">
                        
                        <div class="mb-3">
                            <label class="form-label">Nombre del Producto:</label>
                            <input type="text" name="name" class="form-control" placeholder="Ej. Jabón de tocador" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Descripción:</label>
                            <textarea name="description" class="form-control" placeholder="Detalles de tamaño, marca o empaque" rows="2"></textarea>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Stock Inicial:</label>
                            <input type="number" name="stock" class="form-control" value="0" min="0" required>
                        </div>
                        
                        <button type="submit" class="btn btn-primary w-100">Guardar en Bodega</button>
                    </form>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <div class="<?php echo $es_admin ? 'col-md-8' : 'col-md-12'; ?>">
            <div class="card shadow-sm">
                <div class="card-header bg-secondary text-white">
                    <h5 class="mb-0">Existencias Actuales</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0 align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>ID</th>
                                    <th>Insumo</th>
                                    <th>Descripción</th>
                                    <th>Stock</th>
                                    <th>Alertas</th>
                                    <?php if ($es_admin): ?><th>Acciones</th><?php endif; ?>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (count($items) > 0): ?>
                                    <?php foreach ($items as $item): ?>
                                        <tr>
                                            <td>#<?php echo $item['id']; ?></td>
                                            <td><strong><?php echo $item['name']; ?></strong></td>
                                            <td><?php echo $item['description'] ?: '<span class="text-muted">Sin detalles</span>'; ?></td>
                                            <td><?php echo $item['stock']; ?> uds.</td>
                                            <td>
                                                <?php if ($item['stock'] <= 5): ?>
                                                    <span class="badge bg-danger">Crítico (Surtir)</span>
                                                <?php elseif ($item['stock'] <= 15): ?>
                                                    <span class="badge bg-warning text-dark">Bajo</span>
                                                <?php else: ?>
                                                    <span class="badge bg-success">Abastecido</span>
                                                <?php endif; ?>
                                            </td>
                                            <?php if ($es_admin): ?>
                                            <td>
                                                <a href="suministros.php?eliminar=<?php echo $item['id']; ?>" 
                                                   class="btn btn-sm btn-outline-danger" 
                                                   onclick="return confirm('¿Seguro que deseas remover este insumo?');">
                                                    Eliminar
                                                </a>
                                            </td>
                                            <?php endif; ?>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="<?php echo $es_admin ? 6 : 5; ?>" class="text-center py-4 text-muted">No hay suministros registrados en la base de datos.</td>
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