<?php
if (!defined('BASE_URL')) {
    $script_name = str_replace('\\', '/', $_SERVER['SCRIPT_NAME']);
    $pos = strpos($script_name, '/poo_php_soluciones');
    if ($pos !== false) {
        $base = substr($_SERVER['SCRIPT_NAME'], 0, $pos) . '/poo_php_soluciones/';
    } else {
        $base = '/poo_php_soluciones/';
    }
    define('BASE_URL', $base);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . " - POO PHP" : "POO PHP Soluciones"; ?></title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="<?php echo BASE_URL; ?>css/style.css" rel="stylesheet">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark glass-nav sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="<?php echo BASE_URL; ?>index.php">
                <i class="bi bi-braces-asterisk text-primary me-2 fs-4"></i>
                <span class="glow-text fs-4">POO PHP Soluciones</span>
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item">
                        <a class="nav-link px-3" href="<?php echo BASE_URL; ?>index.php">
                            <i class="bi bi-house-door me-1"></i> Inicio
                        </a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle px-3" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-grid-3x3-gap me-1"></i> Problemas
                        </a>
                        <ul class="dropdown-menu dropdown-menu-dark border-secondary bg-dark" aria-labelledby="navbarDropdown">
                            <li><a class="dropdown-item" href="<?php echo BASE_URL; ?>problema1/index.php">1. Productos</a></li>
                            <li><a class="dropdown-item" href="<?php echo BASE_URL; ?>problema2/index.php">2. Empleados</a></li>
                            <li><a class="dropdown-item" href="<?php echo BASE_URL; ?>problema3/index.php">3. Biblioteca</a></li>
                            <li><a class="dropdown-item" href="<?php echo BASE_URL; ?>problema4/index.php">4. Vehículos</a></li>
                            <li><a class="dropdown-item" href="<?php echo BASE_URL; ?>problema5/index.php">5. Sistema Bancario</a></li>
                            <li><a class="dropdown-item" href="<?php echo BASE_URL; ?>problema6/index.php">6. Control de Personal</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <main class="container my-5 flex-grow-1">
