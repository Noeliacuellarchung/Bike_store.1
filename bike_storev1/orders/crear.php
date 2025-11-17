<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
require_once('../config/db.php');

if (session_status() === PHP_SESSION_NONE) session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $order_date = $_POST['order_date'];
    $estado = $_POST['estado'];

    // Detectar cuál columna existe para el cliente
    try {
        $colsStmt = $pdo->prepare("SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'orders'");
        $colsStmt->execute();
        $cols = $colsStmt->fetchAll(PDO::FETCH_COLUMN);
        
        $hasCustomer = in_array('customer_id', $cols);
        $hasUser = in_array('user_id', $cols);
        $clientCol = $hasCustomer ? 'customer_id' : ($hasUser ? 'user_id' : null);

        if (!$clientCol) {
            throw new Exception('No se encontró columna de cliente (customer_id o user_id)');
        }

        // Obtener el valor del cliente desde el formulario
        $client_value = $_POST[$clientCol] ?? $_POST['client_id'];
        
        // Determinar qué columnas insertar
        $insertCols = [$clientCol, 'order_date', 'estado'];
        $placeholders = ['?', '?', '?'];
        $values = [$client_value, $order_date, $estado];
        
        if (in_array('total_amount', $cols)) {
            $insertCols[] = 'total_amount';
            $placeholders[] = '?';
            $values[] = 0;
        }
        
        $sql = "INSERT INTO orders (" . implode(', ', $insertCols) . ") VALUES (" . implode(', ', $placeholders) . ")";
        $stmt = $pdo->prepare($sql);
        $stmt->execute($values);

        // ID del pedido creado
        $order_id = $pdo->lastInsertId();

        // Verificar que se insertó correctamente
        $check = $pdo->prepare("SELECT * FROM orders WHERE order_id = ?");
        $check->execute([$order_id]);
        $newOrder = $check->fetch();

        if ($newOrder) {
            header("Location: listar.php?mensaje=pedido_creado&order_id=" . $order_id);
            exit();
        } else {
            echo "<div class='alert alert-warning'>El pedido no se pudo confirmar después de la inserción.</div>";
        }
    } catch (Exception $e) {
        echo "<div class='alert alert-danger'>Error al crear pedido: " . htmlspecialchars($e->getMessage()) . "</div>";
    }
}

// incluir header (plantilla con Bootstrap)
include_once('../includes/header.php');
?>

<?php
// Detectar cuál columna usar para el cliente
$colsStmt = $pdo->prepare("SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'orders'");
$colsStmt->execute();
$cols = $colsStmt->fetchAll(PDO::FETCH_COLUMN);
$hasCustomer = in_array('customer_id', $cols);
$hasUser = in_array('user_id', $cols);
$clientCol = $hasCustomer ? 'customer_id' : ($hasUser ? 'user_id' : 'client_id');
$clientLabel = $clientCol === 'customer_id' ? 'ID del Cliente' : 'ID del Usuario';
?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h2 class="card-title text-center mb-4">Crear Nuevo Pedido</h2>

                    <form method="POST" class="g-3">
                        <div class="mb-3">
                            <label class="form-label"><?= $clientLabel ?></label>
                            <input type="number" name="<?= $clientCol ?>" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Fecha del Pedido</label>
                            <input type="date" name="order_date" class="form-control" value="<?= date('Y-m-d') ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Estado</label>
                            <select class="form-select" name="estado" required>
                                <option value="Pendiente">Pendiente</option>
                                <option value="Enviado">Enviado</option>
                                <option value="Entregado">Entregado</option>
                            </select>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-success flex-grow-1">Crear Pedido</button>
                            <a href="listar.php" class="btn btn-secondary">Cancelar</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
// incluir footer
include_once('../includes/footer.php');

