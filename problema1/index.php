<?php
require_once 'classes/Producto.php';

$page_title = "Sistema de Productos";
$productoInfo = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Instanciar el objeto Producto
    $producto = new Producto();
    
    // Asignar los valores a través de los setters
    $producto->setCodigo($_POST['codigo'] ?? '');
    $producto->setNombre($_POST['nombre'] ?? '');
    $producto->setPrecio($_POST['precio'] ?? 0);
    $producto->setExistencia($_POST['existencia'] ?? 0);
    
    // Obtener la información registrada y calculada
    $productoInfo = $producto->mostrarInformacion();
}

include '../includes/header.php';
?>

<div class="row g-4">
    <!-- Título y Regreso -->
    <div class="col-12 d-flex justify-content-between align-items-center mb-2">
        <div>
            <h1 class="glow-text mb-0"><i class="bi bi-box-seam me-2"></i>Sistema de Productos</h1>
            <p class="text-muted mb-0">Gestión básica y cálculo del valor del inventario de productos utilizando POO.</p>
        </div>
        <a href="../index.php" class="btn btn-outline-light border-secondary"><i class="bi bi-arrow-left"></i> Volver al Inicio</a>
    </div>

    <!-- Formulario de Entrada -->
    <div class="col-md-5">
        <div class="glass-card p-4">
            <h3 class="mb-4 text-primary"><i class="bi bi-pencil-square me-2"></i>Registrar Producto</h3>
            <form action="index.php" method="POST">
                <div class="mb-3">
                    <label for="codigo" class="glass-label">Código del Producto</label>
                    <input type="text" class="form-control glass-input" id="codigo" name="codigo" placeholder="Ej. PROD-101" required value="<?php echo htmlspecialchars($_POST['codigo'] ?? ''); ?>">
                </div>
                <div class="mb-3">
                    <label for="nombre" class="glass-label">Nombre del Producto</label>
                    <input type="text" class="form-control glass-input" id="nombre" name="nombre" placeholder="Ej. Laptop Asus ROG" required value="<?php echo htmlspecialchars($_POST['nombre'] ?? ''); ?>">
                </div>
                <div class="row">
                    <div class="col-6 mb-3">
                        <label for="precio" class="glass-label">Precio Unitario (Q)</label>
                        <input type="number" step="0.01" min="0" class="form-control glass-input" id="precio" name="precio" placeholder="0.00" required value="<?php echo htmlspecialchars($_POST['precio'] ?? ''); ?>">
                    </div>
                    <div class="col-6 mb-3">
                        <label for="existencia" class="glass-label">Existencia</label>
                        <input type="number" min="0" class="form-control glass-input" id="existencia" name="existencia" placeholder="0" required value="<?php echo htmlspecialchars($_POST['existencia'] ?? ''); ?>">
                    </div>
                </div>
                <button type="submit" class="btn btn-glow-primary w-100 mt-3">
                    <i class="bi bi-calculator-fill me-2"></i>Calcular Inventario
                </button>
            </form>
        </div>
    </div>

    <!-- Resultados -->
    <div class="col-md-7">
        <div class="glass-card p-4 h-100 d-flex flex-column justify-content-between">
            <div>
                <h3 class="mb-4 text-pink"><i class="bi bi-journal-text me-2"></i>Información del Producto</h3>
                
                <?php if ($productoInfo): ?>
                    <div class="table-responsive">
                        <table class="table glass-table text-white">
                            <tbody>
                                <tr>
                                    <th>Código</th>
                                    <td><span class="badge badge-indigo"><?php echo htmlspecialchars($productoInfo['codigo']); ?></span></td>
                                </tr>
                                <tr>
                                    <th>Nombre</th>
                                    <td><?php echo htmlspecialchars($productoInfo['nombre']); ?></td>
                                </tr>
                                <tr>
                                    <th>Precio</th>
                                    <td>Q <?php echo number_format($productoInfo['precio'], 2); ?></td>
                                </tr>
                                <tr>
                                    <th>Existencia en Inventario</th>
                                    <td><?php echo number_format($productoInfo['existencia']); ?> unidades</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- Tarjeta de Valor Total -->
                    <div class="p-4 rounded-4 mt-4 bg-dark bg-opacity-50 border border-secondary border-opacity-50">
                        <div class="row align-items-center">
                            <div class="col-auto">
                                <div class="bg-primary bg-opacity-20 p-3 rounded-circle text-primary border border-primary border-opacity-25">
                                    <i class="bi bi-currency-dollar fs-3"></i>
                                </div>
                            </div>
                            <div class="col">
                                <span class="text-muted d-block uppercase text-xs font-weight-bold">Valor Total del Inventario</span>
                                <span class="fs-2 fw-bold text-teal">Q <?php echo number_format($productoInfo['valor_inventario'], 2); ?></span>
                            </div>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="text-center py-5 my-3">
                        <i class="bi bi-inboxes text-muted fs-1 mb-3 d-block"></i>
                        <h5 class="text-muted">No hay datos registrados</h5>
                        <p class="text-muted small px-4">Por favor ingrese la información del producto a la izquierda y presione "Calcular Inventario" para visualizar los resultados.</p>
                    </div>
                <?php endif; ?>
            </div>
            
            <div class="mt-4 pt-3 border-top border-secondary border-opacity-20 text-muted small">
                <i class="bi bi-info-circle me-1"></i> El cálculo se realiza mediante el método de clase <code>calcularValorInventario()</code>.
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
