<?php
$page_title = "Inicio - Menú de Soluciones POO";
include 'includes/header.php';
?>

<!-- Banner Principal -->
<div class="row mb-5">
    <div class="col-12 text-center py-5 px-4 glass-card">
        <h1 class="display-4 fw-extrabold mb-3"><span class="glow-text">Problemas Básicos de POO en PHP</span></h1>
        <p class="lead text-muted mx-auto" style="max-width: 800px;">
            Resolución interactiva de ejercicios prácticos aplicando el paradigma de Programación Orientada a Objetos, estructurado en paquetes independientes y con una interfaz moderna, limpia y responsiva.
        </p>
        <div class="d-flex justify-content-center gap-3 mt-4 flex-wrap">
            <span class="badge badge-indigo py-2 px-3 fs-6 rounded-pill"><i class="bi bi-code-slash me-2"></i>PHP 8.x</span>
            <span class="badge badge-pink py-2 px-3 fs-6 rounded-pill"><i class="bi bi-diagram-3-fill me-2"></i>Herencia y Polimorfismo</span>
            <span class="badge badge-teal py-2 px-3 fs-6 rounded-pill"><i class="bi bi-window-fullscreen me-2"></i>Bootstrap 5 & CSS Grid</span>
        </div>
    </div>
</div>

<!-- Grid de Problemas -->
<div class="row g-4">
    
    <!-- Problema 1 -->
    <div class="col-md-6 col-lg-4">
        <div class="glass-card p-4 h-100 d-flex flex-column justify-content-between">
            <div>
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div class="bg-primary bg-opacity-20 p-3 rounded-4 text-primary border border-primary border-opacity-25">
                        <i class="bi bi-box-seam fs-3"></i>
                    </div>
                    <span class="badge badge-teal">Problema 1</span>
                </div>
                <h4 class="text-white fw-bold mb-2">Sistema de Productos</h4>
                <p class="text-muted small">
                    Implementación de la clase <code>Producto</code>. Asigna atributos, muestra valores registrados y calcula el valor monetario total del inventario.
                </p>
                <div class="mb-4">
                    <span class="text-muted text-xs d-block mb-1">Clases Clave:</span>
                    <span class="badge badge-indigo">Producto</span>
                </div>
            </div>
            <a href="problema1/index.php" class="btn btn-glow-primary w-100">
                <i class="bi bi-arrow-right-circle me-2"></i>Ver Solución
            </a>
        </div>
    </div>

    <!-- Problema 2 -->
    <div class="col-md-6 col-lg-4">
        <div class="glass-card p-4 h-100 d-flex flex-column justify-content-between">
            <div>
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div class="bg-secondary bg-opacity-20 p-3 rounded-4 text-secondary border border-secondary border-opacity-25">
                        <i class="bi bi-people fs-3"></i>
                    </div>
                    <span class="badge badge-teal">Problema 2</span>
                </div>
                <h4 class="text-white fw-bold mb-2">Gestión de Empleados</h4>
                <p class="text-muted small">
                    Administración de personal. Calcula el salario mensual multiplicando horas trabajadas por cuota, deduciendo las retenciones legales del IGSS.
                </p>
                <div class="mb-4">
                    <span class="text-muted text-xs d-block mb-1">Clases Clave:</span>
                    <span class="badge badge-indigo">Empleado</span>
                </div>
            </div>
            <a href="problema2/index.php" class="btn btn-glow-primary w-100">
                <i class="bi bi-arrow-right-circle me-2"></i>Ver Solución
            </a>
        </div>
    </div>

    <!-- Problema 3 -->
    <div class="col-md-6 col-lg-4">
        <div class="glass-card p-4 h-100 d-flex flex-column justify-content-between">
            <div>
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div class="bg-success bg-opacity-20 p-3 rounded-4 text-success border border-success border-opacity-25">
                        <i class="bi bi-book fs-3"></i>
                    </div>
                    <span class="badge badge-teal">Problema 3</span>
                </div>
                <h4 class="text-white fw-bold mb-2">Biblioteca Virtual</h4>
                <p class="text-muted small">
                    Registro de libros por código ISBN, título, autor y año de publicación, organizados como un catálogo de obras literarias persistente.
                </p>
                <div class="mb-4">
                    <span class="text-muted text-xs d-block mb-1">Clases Clave:</span>
                    <span class="badge badge-indigo">Libro</span>
                </div>
            </div>
            <a href="problema3/index.php" class="btn btn-glow-primary w-100">
                <i class="bi bi-arrow-right-circle me-2"></i>Ver Solución
            </a>
        </div>
    </div>

    <!-- Problema 4 -->
    <div class="col-md-6 col-lg-4">
        <div class="glass-card p-4 h-100 d-flex flex-column justify-content-between">
            <div>
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div class="bg-warning bg-opacity-20 p-3 rounded-4 text-warning border border-warning border-opacity-25">
                        <i class="bi bi-car-front fs-3"></i>
                    </div>
                    <span class="badge badge-teal">Problema 4</span>
                </div>
                <h4 class="text-white fw-bold mb-2">Sistema de Vehículos</h4>
                <p class="text-muted small">
                    Demostración de jerarquía. Las clases hijas <code>Automovil</code> y <code>Motocicleta</code> heredan datos y comportamientos del padre <code>Vehiculo</code>.
                </p>
                <div class="mb-4">
                    <span class="text-muted text-xs d-block mb-1">Estructura OOP:</span>
                    <span class="badge badge-indigo">Vehiculo</span>
                    <span class="text-muted">➔</span>
                    <span class="badge badge-pink">Auto / Moto</span>
                </div>
            </div>
            <a href="problema4/index.php" class="btn btn-glow-primary w-100">
                <i class="bi bi-arrow-right-circle me-2"></i>Ver Solución
            </a>
        </div>
    </div>

    <!-- Problema 5 -->
    <div class="col-md-6 col-lg-4">
        <div class="glass-card p-4 h-100 d-flex flex-column justify-content-between">
            <div>
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div class="bg-info bg-opacity-20 p-3 rounded-4 text-info border border-info border-opacity-25">
                        <i class="bi bi-bank fs-3"></i>
                    </div>
                    <span class="badge badge-teal">Problema 5</span>
                </div>
                <h4 class="text-white fw-bold mb-2">Sistema Bancario</h4>
                <p class="text-muted small">
                    Modelo de cuentas financieras. Representación de <code>CuentaAhorro</code> (con tasas de interés) y <code>CuentaCorriente</code> (con límites de débito).
                </p>
                <div class="mb-4">
                    <span class="text-muted text-xs d-block mb-1">Estructura OOP:</span>
                    <span class="badge badge-indigo">CuentaBancaria</span>
                    <span class="text-muted">➔</span>
                    <span class="badge badge-pink">Ahorro / Corriente</span>
                </div>
            </div>
            <a href="problema5/index.php" class="btn btn-glow-primary w-100">
                <i class="bi bi-arrow-right-circle me-2"></i>Ver Solución
            </a>
        </div>
    </div>

    <!-- Problema 6 -->
    <div class="col-md-6 col-lg-4">
        <div class="glass-card p-4 h-100 d-flex flex-column justify-content-between">
            <div>
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div class="bg-danger bg-opacity-20 p-3 rounded-4 text-danger border border-danger border-opacity-25">
                        <i class="bi bi-person-workspace fs-3"></i>
                    </div>
                    <span class="badge badge-teal">Problema 6</span>
                </div>
                <h4 class="text-white fw-bold mb-2">Control de Personal</h4>
                <p class="text-muted small">
                    Planilla de personal completa. Cálculos diferenciados de sueldo líquido e IGSS según contrato de Tiempo Completo o Por Horas.
                </p>
                <div class="mb-4">
                    <span class="text-muted text-xs d-block mb-1">Estructura OOP:</span>
                    <span class="badge badge-indigo">Empleado</span>
                    <span class="text-muted">➔</span>
                    <span class="badge badge-pink">Completo / Horas</span>
                </div>
            </div>
            <a href="problema6/index.php" class="btn btn-glow-primary w-100">
                <i class="bi bi-arrow-right-circle me-2"></i>Ver Solución
            </a>
        </div>
    </div>

</div>

<?php include 'includes/footer.php'; ?>
