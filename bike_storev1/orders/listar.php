<?php
require_once('../config/db.php');

if (session_status() === PHP_SESSION_NONE) session_start();

// Obtener el filtro de búsqueda
$search = isset($_POST['search']) ? $_POST['search'] : '';

// Detectar si las columnas customer_id o user_id existen en la tabla orders
$colsStmt = $pdo->prepare("SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'orders'");
$colsStmt->execute();
$cols = $colsStmt->fetchAll(PDO::FETCH_COLUMN);
$hasCustomer = in_array('customer_id', $cols);
$hasUser = in_array('user_id', $cols);

$clientCol = $hasCustomer ? 'customer_id' : ($hasUser ? 'user_id' : null);
$params = [];

// Obtener todos los pedidos (JOIN es opcional para mostrar nombre)
$select = "SELECT o.* FROM orders o";

// Si el usuario es admin mostramos todos (con búsqueda opcional)
if (!empty($_SESSION['role']) && strtolower($_SESSION['role']) === 'admin') {
    $whereParts = [];
    if (!empty($search)) {
        if ($clientCol) {
            $whereParts[] = "o." . $clientCol . " LIKE ?";
            $params[] = '%' . $search . '%';
        }
        $whereParts[] = "o.order_id LIKE ?";
        $params[] = '%' . $search . '%';
        $whereParts[] = "o.estado LIKE ?";
        $params[] = '%' . $search . '%';
        $sql = $select . " WHERE " . implode(' OR ', $whereParts);
    } else {
        $sql = $select;
    }
} else {
    // Usuario normal: filtrar por su user_id (o customer_id según exista)
    $userId = $_SESSION['user_id'] ?? '';
    if ($clientCol) {
        $sql = $select . " WHERE o." . $clientCol . " = ?";
        $params[] = $userId;
        if (!empty($search)) {
            $sql .= " AND (o.order_id LIKE ? OR o.estado LIKE ?)";
            $params[] = '%' . $search . '%';
            $params[] = '%' . $search . '%';
        }
    } else {
        // No hay columna cliente conocida; mostrar nada
        $sql = $select . " WHERE 0";
    }
}

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$pedidos = $stmt->fetchAll();

// Obtener nombres de usuarios para mostrar en la tabla
$usuariosMap = [];
try {
    $usuarios = $pdo->query("SELECT user_id, usuario FROM usuarios")->fetchAll();
    foreach ($usuarios as $u) {
        $usuariosMap[$u['user_id']] = $u['usuario'];
    }
} catch (Exception $e) {
    // Si falla, simplemente mostraremos IDs
}
?>

<?php include_once($_SERVER['DOCUMENT_ROOT'].'/bike_storev1/includes/header.php'); ?>

<div class="container mt-5">
    <h2 class="mb-4 text-center">Listado de Pedidos</h2>

    <!-- Mensajes de éxito/error -->
    <?php if (isset($_GET['mensaje'])): ?>
        <?php if ($_GET['mensaje'] === 'pedido_creado'): ?>
            <div class="alert alert-success alert-dismissible fade show">
                ✓ Pedido creado exitosamente
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php elseif ($_GET['mensaje'] === 'pedido_anulado'): ?>
            <div class="alert alert-info alert-dismissible fade show">
                ✓ Pedido anulado correctamente
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
    <?php endif; ?>

    <?php if (isset($_GET['error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            ✗ Error: <?= htmlspecialchars($_GET['error']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Filtro y botones -->
    <div class="row mb-4">

        <!-- Filtro -->
        <div class="col-md-5">
            <form method="POST">
                <div class="input-group">
                    <input type="text"
                           class="form-control"
                           name="search"
                           placeholder="Buscar por ID Cliente, Pedido o Estado"
                           value="<?= htmlspecialchars($search) ?>">

                    <button class="btn btn-outline-secondary ms-2" type="submit">Buscar</button>
                </div>
            </form>
        </div>

        <!-- Crear Pedido -->
        <div class="col-md-3 text-start">
            <a href="crear.php" class="btn btn-success">➕ Crear Pedido</a>
        </div>

        <!-- Volver al inicio -->
        <div class="col-md-4 text-end">
            <a href="/bike_storev1/" class="btn btn-secondary">Volver al Inicio</a>
        </div>
    </div>

    <!-- TABLA -->
    <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Cliente</th>
                <th>Fecha</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>

        <tbody>
            <?php if (count($pedidos) > 0): ?>
                <?php foreach ($pedidos as $pedido): ?>
                    <?php
                    // Obtener el nombre del cliente desde el mapa
                    $clientValue = $pedido[$clientCol] ?? $pedido['customer_id'] ?? $pedido['user_id'] ?? null;
                    $clientName = ($clientValue && isset($usuariosMap[$clientValue])) ? $usuariosMap[$clientValue] : $clientValue;
                    ?>
                    <tr>
                        <td><?= $pedido['order_id'] ?></td>
                        <td><?= htmlspecialchars($clientName ?? 'N/A') ?></td>
                        <td><?= $pedido['order_date'] ?></td>
                        <td><?= $pedido['estado'] ?></td>

                        <td>
                            <a href="editar.php?order_id=<?= $pedido['order_id'] ?>" 
                               class="btn btn-warning btn-sm">
                               Editar
                            </a>

                            <a href="anular.php?order_id=<?= $pedido['order_id'] ?>" 
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('¿Está seguro de anular este pedido?')">
                               Anular
                            </a>

                            <!-- Ver Productos del Pedido -->
                            <a href="../order_items/listar_item.php?order_id=<?= $pedido['order_id'] ?>" 
                               class="btn btn-primary btn-sm">
                                Ver Productos
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" class="text-center text-muted py-4">No hay pedidos disponibles</td>
                </tr>
            <?php endif; ?>
        </tbody>

    </table>
</div>

<?php include_once($_SERVER['DOCUMENT_ROOT'].'/bike_storev1/includes/footer.php'); ?>
