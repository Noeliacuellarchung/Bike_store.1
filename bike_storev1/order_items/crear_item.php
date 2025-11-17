<?php
require_once('../config/db.php');

// Validar que exista order_id en GET
if (!isset($_GET['order_id'])) {
    echo "Error: No se proporcionó el ID del pedido.";
    exit();
}

$order_id = $_GET['order_id'];

// Verificar si el pedido existe
$sql = "SELECT * FROM orders WHERE order_id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$order_id]);
$order = $stmt->fetch();

if (!$order) {
    echo "Error: El ID del pedido no existe en la base de datos.";
    exit();
}

// Si envían el formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $product_id = $_POST['product_id'];
    $quantity = $_POST['quantity'];
    $price = $_POST['price'];
    $subtotal = $quantity * $price;

    // Insertar el artículo
    $sql = "INSERT INTO order_items (order_id, product_id, quantity, price, subtotal)
            VALUES (?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$order_id, $product_id, $quantity, $price, $subtotal]);

    // Volver al listado de artículos
    header("Location: listar_item.php?order_id=$order_id");
    exit();
}
?>

<?php include_once($_SERVER['DOCUMENT_ROOT'].'/bike_storev1/includes/header.php'); ?>

<div class="container mt-5">
    <h2 class="mb-4 text-center">Agregar Artículo al Pedido</h2>

    <div class="row justify-content-center">
        <div class="col-12 col-md-8 col-lg-6">
            <form action="crear_item.php?order_id=<?= $order_id ?>" method="POST" class="shadow-sm p-4 rounded border bg-white">

                <div class="mb-3">
                    <label class="form-label">ID del Producto</label>
                    <input type="number" class="form-control" name="product_id" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Cantidad</label>
                    <input type="number" class="form-control" name="quantity" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Precio</label>
                    <input type="number" step="0.01" class="form-control" name="price" required>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-success flex-grow-1">Agregar Artículo</button>
                    <a href="listar_item.php?order_id=<?= $order_id ?>" class="btn btn-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>

<?php include_once($_SERVER['DOCUMENT_ROOT'].'/bike_storev1/includes/footer.php'); ?>
