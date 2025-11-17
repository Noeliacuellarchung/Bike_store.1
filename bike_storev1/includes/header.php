<?php if (session_status() === PHP_SESSION_NONE) session_start(); ?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bike Store</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Optional: Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        .navbar-custom {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .navbar-custom .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            transition: transform 0.3s;
        }
        .navbar-custom .navbar-brand:hover {
            transform: scale(1.05);
        }
        .navbar-custom .nav-link {
            font-weight: 500;
            transition: all 0.3s;
            position: relative;
            margin: 0 8px;
        }
        .navbar-custom .nav-link:hover {
            color: #ffd700 !important;
            transform: translateY(-2px);
        }
        .navbar-custom .nav-link::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: -5px;
            left: 50%;
            background: #ffd700;
            transition: all 0.3s;
            transform: translateX(-50%);
        }
        .navbar-custom .nav-link:hover::after {
            width: 100%;
        }
        .user-dropdown {
            background: rgba(255,255,255,0.1);
            border-radius: 8px;
            padding: 8px 12px;
            transition: all 0.3s;
        }
        .user-dropdown:hover {
            background: rgba(255,255,255,0.2);
        }
    </style>

</head>
<body class="d-flex flex-column min-vh-100">

<?php if (!empty($_SESSION['username'] ?? null)): ?>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center" href="/bike_storev1/">
        <i class="bi bi-bicycle me-2"></i>
        <span>Bike Store</span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="mainNav">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
            <a class="nav-link active" aria-current="page" href="/bike_storev1/">
                <i class="bi bi-house me-1"></i>Inicio
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="/bike_storev1/productos/listar.php">
                <i class="bi bi-bicycle me-1"></i>Productos
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="/bike_storev1/categorias/listar.php">
                <i class="bi bi-tags me-1"></i>Categorías
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="/bike_storev1/orders/listar.php">
                <i class="bi bi-bag-check me-1"></i>Pedidos
            </a>
        </li>
      </ul>

      <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
        <?php if (!empty($_SESSION['username'] ?? null)): ?>
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" id="userMenu" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="bi bi-person-circle me-2"></i><?= htmlspecialchars($_SESSION['username']) ?>
                </a>
                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userMenu">
                    <li><a class="dropdown-item" href="/bike_storev1/usuarios/editar.php?user_id=<?= $_SESSION['user_id'] ?? '' ?>">
                        <i class="bi bi-person me-2"></i>Mi perfil
                    </a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="/bike_storev1/logout.php?logout=true">
                        <i class="bi bi-box-arrow-right me-2"></i>Cerrar sesión
                    </a></li>
                </ul>
            </li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
<?php endif; ?>

<main class="container py-4">
