<?php
session_start();
require_once('config/db.php'); // Asegúrate de que esta ruta sea correcta

// Verificar si el usuario ya está logueado
if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $role = $_SESSION['role'];
    $username = $_SESSION['username'];
} else {
    $user_id = null;
    $role = null;
    $username = null;
}

// Lógica de login
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$user_id) {
    // Recibir los datos del formulario
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Aquí, estamos utilizando 'usuario' porque esa es la columna que contiene el nombre de usuario en la base de datos
    $sql = "SELECT * FROM usuarios WHERE usuario = ?"; // Cambié 'nombre_usuario' por 'usuario'
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    // Verificar si el usuario existe y si la contraseña es correcta (usando password_verify para comparar la contraseña cifrada)
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['user_id']; // Guardamos el user_id en la sesión
        $_SESSION['username'] = $user['usuario']; // Guardamos el nombre de usuario
        $_SESSION['role'] = $user['role']; // Guardamos el rol (asegúrate de tener este campo en la base de datos)

        // Redirigir según el rol
        if ($user['role'] == 'admin') {
            header('Location: index.php'); // Redirige a la página principal para admin
            exit();
        } else {
            header('Location: index.php'); // Redirige a la página principal para usuario
            exit();
        }
    } else {
        $error_message = 'Credenciales incorrectas';
    }
}

// Lógica de logout
if (isset($_GET['logout'])) {
    session_unset();
    session_destroy();
    header('Location: index.php');
    exit();
}
?>

<?php include_once($_SERVER['DOCUMENT_ROOT'].'/bike_storev1/includes/header.php'); ?>

    <!-- Formulario de login / Dashboard -->
    <?php if (!$user_id): ?>
        <div class="container mt-5">
            <h2 class="text-center mb-4">Iniciar Sesión</h2>
            <?php if (isset($error_message)): ?>
                <div class="alert alert-danger text-center"><?= $error_message ?></div>
            <?php endif; ?>
            <form method="POST" class="p-4 shadow-sm rounded border mx-auto" style="max-width: 450px;">
                <div class="mb-3">
                    <label class="form-label">Usuario</label>
                    <input type="text" name="username" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Contraseña</label>
                    <input type="password" name="password" class="form-control" required>
                </div>

                <button type="submit" class="btn btn-primary w-100">Iniciar sesión</button>
            </form>
        </div>
    <?php else: ?>
        <!-- Si el usuario está logueado, mostramos la página principal -->
        <div class="container-fluid py-5">
            <div class="container">
                <!-- Encabezado de bienvenida -->
                <div class="row mb-5">
                    <div class="col-12">
                        <div class="card border-0 shadow">
                            <div class="card-body bg-primary text-white p-5">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div>
                                        <h1 class="display-5 fw-bold mb-2">¡Bienvenido, <?= htmlspecialchars($username) ?>!</h1>
                                        <p class="fs-5 mb-0">Rol: <span class="badge bg-light text-dark"><?= htmlspecialchars(strtoupper($role)) ?></span></p>
                                    </div>
                                    <div class="fs-1">
                                        <i class="bi bi-person-circle"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tarjetas de acceso rápido -->
                <div class="row g-4">
                    <!-- Productos -->
                    <div class="col-12 col-md-6 col-lg-6">
                        <a href="productos/listar.php" class="text-decoration-none">
                            <div class="card h-100 shadow-sm">
                                <div class="card-header bg-danger text-white">
                                    <i class="bi bi-bicycle me-2"></i>Productos
                                </div>
                                <div class="card-body">
                                    <p class="card-text">Explora nuestro catálogo completo de bicicletas y accesorios</p>
                                    <small class="text-primary fw-bold">Ver catálogo →</small>
                                </div>
                            </div>
                        </a>
                    </div>

                    <!-- Categorías -->
                    <div class="col-12 col-md-6 col-lg-6">
                        <a href="categorias/listar.php" class="text-decoration-none">
                            <div class="card h-100 shadow-sm">
                                <div class="card-header bg-info text-white">
                                    <i class="bi bi-tags me-2"></i>Categorías
                                </div>
                                <div class="card-body">
                                    <p class="card-text">Organiza y navega productos por categoría</p>
                                    <small class="text-primary fw-bold">Explorar →</small>
                                </div>
                            </div>
                        </a>
                    </div>

                    <!-- Pedidos -->
                    <div class="col-12 col-md-6 col-lg-6">
                        <a href="orders/listar.php" class="text-decoration-none">
                            <div class="card h-100 shadow-sm">
                                <div class="card-header bg-warning text-dark">
                                    <i class="bi bi-bag-check me-2"></i>Pedidos
                                </div>
                                <div class="card-body">
                                    <p class="card-text">Gestiona tus pedidos y revisa el estado de tus compras</p>
                                    <div class="d-flex justify-content-between">
                                        <small class="text-primary fw-bold">Ver pedidos →</small>
                                        <?php
                                        $pendingCount = 0;
                                        try {
                                            if (!empty($user_id)) {
                                                $cols = $pdo->query("SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'orders'")->fetchAll(PDO::FETCH_COLUMN);
                                                $clientCol = in_array('customer_id', $cols) ? 'customer_id' : (in_array('user_id', $cols) ? 'user_id' : null);
                                                if ($clientCol) {
                                                    if (strtolower($role) === 'admin') {
                                                        $countStmt = $pdo->prepare("SELECT COUNT(*) FROM orders WHERE LOWER(estado) = 'pendiente'");
                                                        $countStmt->execute();
                                                        $pendingCount = (int) $countStmt->fetchColumn();
                                                    } else {
                                                        $countStmt = $pdo->prepare("SELECT COUNT(*) FROM orders WHERE " . $clientCol . " = ? AND LOWER(estado) = 'pendiente'");
                                                        $countStmt->execute([$user_id]);
                                                        $pendingCount = (int) $countStmt->fetchColumn();
                                                    }
                                                }
                                            }
                                        } catch (Exception $e) {
                                            $pendingCount = 0;
                                        }
                                        ?>
                                        <?php if ($pendingCount > 0): ?>
                                            <span class="badge bg-danger"><?= $pendingCount ?> pendientes</span>
                                        <?php else: ?>
                                            <span class="badge bg-success">Al día</span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>

                    <!-- Usuarios (solo admin) -->
                    <?php if ($role == 'admin'): ?>
                    <div class="col-12 col-md-6 col-lg-6">
                        <a href="usuarios/listar.php" class="text-decoration-none">
                            <div class="card h-100 shadow-sm">
                                <div class="card-header bg-success text-white">
                                    <i class="bi bi-people me-2"></i>Usuarios
                                </div>
                                <div class="card-body">
                                    <p class="card-text">Administra usuarios y permisos del sistema</p>
                                    <small class="text-primary fw-bold">Administrar →</small>
                                </div>
                            </div>
                        </a>
                    </div>
                    <?php endif; ?>
                </div>

                <!-- Sección de información rápida -->
                <div class="row mt-5">
                    <div class="col-12">
                        <div class="card border-0 shadow-sm">
                            <div class="card-body">
                                <h6 class="card-title text-muted fw-bold">Información de tu cuenta</h6>
                                <hr>
                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <div class="d-flex align-items-center">
                                            <i class="bi bi-person fs-3 text-primary me-3"></i>
                                            <div>
                                                <p class="mb-1 small text-muted">Usuario</p>
                                                <p class="mb-0 fw-bold"><?= htmlspecialchars($username) ?></p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="d-flex align-items-center">
                                            <i class="bi bi-shield-check fs-3 text-success me-3"></i>
                                            <div>
                                                <p class="mb-1 small text-muted">Rol</p>
                                                <p class="mb-0 fw-bold"><?= htmlspecialchars(ucfirst($role)) ?></p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="d-flex align-items-center justify-content-between">
                                            <div>
                                                <p class="mb-1 small text-muted">Acciones</p>
                                                <a href="logout.php?logout=true" class="btn btn-sm btn-outline-danger">Cerrar sesión</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>

<?php include_once($_SERVER['DOCUMENT_ROOT'].'/bike_storev1/includes/footer.php'); ?>
