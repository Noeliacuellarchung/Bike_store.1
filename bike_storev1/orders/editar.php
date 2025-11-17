<?php
require_once('../config/db.php');

// Obtener el ID del pedido a editar
$order_id = isset($_GET['order_id']) ? $_GET['order_id'] : 0;

// Consultar el pedido en la base de datos
$sql = "SELECT * FROM orders WHERE order_id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$order_id]);
$order = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Recuperar los datos del formulario
    $order_id = $_POST['order_id'];
    $customer_id = $_POST['customer_id'];
    $order_date = $_POST['order_date'];
    $user_id = $_POST['user_id'];

    // Asegurarse de que el campo 'estado' se reciba correctamente
    $estado = isset($_POST['estado']) ? $_POST['estado'] : 'Pendiente'; // Valor predeterminado 'Pendiente'

    // Validar los datos antes de la actualización
    if (empty($customer_id) || empty($order_date) || empty($user_id)) {
        $error_message = "Todos los campos son obligatorios.";
    } else {
        // Actualizar el pedido en la base de datos
        $sql = "UPDATE orders SET customer_id = ?, order_date = ?, user_id = ?, estado = ? WHERE order_id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$customer_id, $order_date, $user_id, $estado, $order_id]);

        // Redirigir al listado de pedidos después de actualizar
        header("Location: listar.php");
        exit();
    }
}
?>

<?php include_once($_SERVER['DOCUMENT_ROOT'].'/bike_storev1/includes/header.php'); ?>

<div class="container mt-5">
    <h2 class="mb-4 text-center text-primary">Editar Pedido</h2>

    <!-- Mostrar mensaje de error si existe -->
    <?php if (isset($error_message)): ?>
        <div class="alert alert-danger">
            <?= $error_message ?>
        </div>
    <?php endif; ?>

    <form method="post" class="p-4 shadow-lg rounded-3 bg-white" style="max-width: 600px; margin: auto;">
        <!-- Input hidden para el ID del Pedido -->
        <input type="hidden" name="order_id" value="<?= htmlspecialchars($order['order_id']) ?>">

        <!-- Campo ID del Cliente -->
        <div class="mb-3">
            <label for="customer_id" class="form-label">ID del Cliente</label>
            <input type="text" class="form-control" id="customer_id" name="customer_id" value="<?= htmlspecialchars($order['customer_id']) ?>" required>
        </div>

        <!-- Campo Fecha del Pedido -->
        <div class="mb-3">
            <label for="order_date" class="form-label">Fecha del Pedido</label>
            <input type="date" class="form-control" id="order_date" name="order_date" value="<?= htmlspecialchars($order['order_date']) ?>" required>
        </div>

        <!-- Campo ID del Usuario -->
        <div class="mb-3">
            <label for="user_id" class="form-label">ID del Usuario</label>
            <input type="text" class="form-control" id="user_id" name="user_id" value="<?= htmlspecialchars($order['user_id']) ?>" required>
        </div>

        <!-- Campo Estado del Pedido -->
        <div class="mb-3">
            <label for="estado" class="form-label">Estado del Pedido</label>
            <select class="form-select" id="estado" name="estado" required>
                <option value="Pendiente" <?= $order['estado'] == 'Pendiente' ? 'selected' : '' ?>>Pendiente</option>
                <option value="Enviado" <?= $order['estado'] == 'Enviado' ? 'selected' : '' ?>>Enviado</option>
                <option value="Entregado" <?= $order['estado'] == 'Entregado' ? 'selected' : '' ?>>Entregado</option>
            </select>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary flex-grow-1">Actualizar Pedido</button>
            <a href="listar.php" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>
</div>

<?php include_once($_SERVER['DOCUMENT_ROOT'].'/bike_storev1/includes/footer.php'); ?>
