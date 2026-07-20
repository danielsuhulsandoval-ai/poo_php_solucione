<?php
require_once 'classes/Automovil.php';
require_once 'classes/Motocicleta.php';

$page_title = "Sistema de Vehículos";
$vehiculoInfo = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tipo = $_POST['tipo_select'] ?? 'automovil';
    
    if ($tipo === 'automovil') {
        $auto = new Automovil();
        // Propiedades de la clase padre (Vehiculo)
        $auto->setPlaca($_POST['placa'] ?? '');
        $auto->setMarca($_POST['marca'] ?? '');
        $auto->setModelo($_POST['modelo'] ?? 0);
        $auto->setPrecio($_POST['precio'] ?? 0);
        
        // Propiedades de la clase hija (Automovil)
        $auto->setTipoVehiculo($_POST['tipo_vehiculo'] ?? '');
        $auto->setNumeroPuertas($_POST['numero_puertas'] ?? 4);
        $auto->setTipoCombustible($_POST['tipo_combustible'] ?? '');
        
        $vehiculoInfo = $auto->mostrarInformacion();
    } else {
        $moto = new Motocicleta();
        // Propiedades de la clase padre (Vehiculo)
        $moto->setPlaca($_POST['placa'] ?? '');
        $moto->setMarca($_POST['marca'] ?? '');
        $moto->setModelo($_POST['modelo'] ?? 0);
        $moto->setPrecio($_POST['precio'] ?? 0);
        
        // Propiedades de la clase hija (Motocicleta)
        $moto->setCilindrada($_POST['cilindrada'] ?? '');
        $moto->setTipoMoto($_POST['tipo_moto'] ?? '');
        
        $vehiculoInfo = $moto->mostrarInformacion();
    }
}

include '../includes/header.php';
?>

<div class="row g-4">
    <!-- Título y Regreso -->
    <div class="col-12 d-flex justify-content-between align-items-center mb-2">
        <div>
            <h1 class="glow-text mb-0"><i class="bi bi-car-front me-2"></i>Sistema de Vehículos</h1>
            <p class="text-muted mb-0">Demostración de Herencia y Polimorfismo en PHP. Clases hijas heredan de la clase base Vehículo.</p>
        </div>
        <a href="../index.php" class="btn btn-outline-light border-secondary"><i class="bi bi-arrow-left"></i> Volver al Inicio</a>
    </div>

    <!-- Formulario de Entrada -->
    <div class="col-md-5">
        <div class="glass-card p-4">
            <h3 class="mb-4 text-primary"><i class="bi bi-plus-circle-fill me-2"></i>Registrar Vehículo</h3>
            <form action="index.php" method="POST" id="vehicleForm">
                
                <!-- Tipo de Vehículo -->
                <div class="mb-3">
                    <label for="tipo_select" class="glass-label">Tipo de Registro</label>
                    <select class="form-select glass-input" id="tipo_select" name="tipo_select" onchange="toggleVehicleFields()" required>
                        <option value="automovil" <?php echo (isset($_POST['tipo_select']) && $_POST['tipo_select'] === 'automovil') ? 'selected' : ''; ?>>🚗 Automóvil</option>
                        <option value="motocicleta" <?php echo (isset($_POST['tipo_select']) && $_POST['tipo_select'] === 'motocicleta') ? 'selected' : ''; ?>>🏍️ Motocicleta</option>
                    </select>
                </div>

                <div class="border-top border-secondary border-opacity-20 my-3 pt-3">
                    <h6 class="text-muted mb-3"><i class="bi bi-gear-wide-connected me-1"></i>Datos Generales (Vehículo Base)</h6>
                    
                    <div class="row">
                        <div class="col-6 mb-3">
                            <label for="placa" class="glass-label">Número de Placa</label>
                            <input type="text" class="form-control glass-input" id="placa" name="placa" placeholder="Ej. P-123ABC" required value="<?php echo htmlspecialchars($_POST['placa'] ?? ''); ?>">
                        </div>
                        <div class="col-6 mb-3">
                            <label for="marca" class="glass-label">Marca</label>
                            <input type="text" class="form-control glass-input" id="marca" name="marca" placeholder="Ej. Toyota" required value="<?php echo htmlspecialchars($_POST['marca'] ?? ''); ?>">
                        </div>
                        <div class="col-6 mb-3">
                            <label for="modelo" class="glass-label">Modelo (Año)</label>
                            <input type="number" min="1900" max="<?php echo date('Y') + 2; ?>" class="form-control glass-input" id="modelo" name="modelo" placeholder="Ej. 2024" required value="<?php echo htmlspecialchars($_POST['modelo'] ?? ''); ?>">
                        </div>
                        <div class="col-6 mb-3">
                            <label for="precio" class="glass-label">Precio (Q)</label>
                            <input type="number" step="0.01" min="0" class="form-control glass-input" id="precio" name="precio" placeholder="0.00" required value="<?php echo htmlspecialchars($_POST['precio'] ?? ''); ?>">
                        </div>
                    </div>
                </div>

                <!-- Campos específicos para Automóvil -->
                <div id="fields_automovil" class="border-top border-secondary border-opacity-20 my-3 pt-3">
                    <h6 class="text-muted mb-3"><i class="bi bi-car-front me-1"></i>Detalles de Automóvil</h6>
                    <div class="mb-3">
                        <label for="tipo_vehiculo" class="glass-label">Tipo de Automóvil</label>
                        <select class="form-select glass-input" id="tipo_vehiculo" name="tipo_vehiculo">
                            <option value="Sedán" <?php echo (isset($_POST['tipo_vehiculo']) && $_POST['tipo_vehiculo'] === 'Sedán') ? 'selected' : ''; ?>>Sedán</option>
                            <option value="Hatchback" <?php echo (isset($_POST['tipo_vehiculo']) && $_POST['tipo_vehiculo'] === 'Hatchback') ? 'selected' : ''; ?>>Hatchback</option>
                            <option value="Pick-up" <?php echo (isset($_POST['tipo_vehiculo']) && $_POST['tipo_vehiculo'] === 'Pick-up') ? 'selected' : ''; ?>>Pick-up</option>
                            <option value="SUV" <?php echo (isset($_POST['tipo_vehiculo']) && $_POST['tipo_vehiculo'] === 'SUV') ? 'selected' : ''; ?>>SUV</option>
                            <option value="Crossover" <?php echo (isset($_POST['tipo_vehiculo']) && $_POST['tipo_vehiculo'] === 'Crossover') ? 'selected' : ''; ?>>Crossover</option>
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-6 mb-3">
                            <label for="numero_puertas" class="glass-label">Puertas</label>
                            <input type="number" min="2" max="6" class="form-control glass-input" id="numero_puertas" name="numero_puertas" value="<?php echo htmlspecialchars($_POST['numero_puertas'] ?? '4'); ?>">
                        </div>
                        <div class="col-6 mb-3">
                            <label for="tipo_combustible" class="glass-label">Combustible</label>
                            <select class="form-select glass-input" id="tipo_combustible" name="tipo_combustible">
                                <option value="Gasolina" <?php echo (isset($_POST['tipo_combustible']) && $_POST['tipo_combustible'] === 'Gasolina') ? 'selected' : ''; ?>>Gasolina</option>
                                <option value="Diesel" <?php echo (isset($_POST['tipo_combustible']) && $_POST['tipo_combustible'] === 'Diesel') ? 'selected' : ''; ?>>Diesel</option>
                                <option value="Híbrido" <?php echo (isset($_POST['tipo_combustible']) && $_POST['tipo_combustible'] === 'Híbrido') ? 'selected' : ''; ?>>Híbrido</option>
                                <option value="Eléctrico" <?php echo (isset($_POST['tipo_combustible']) && $_POST['tipo_combustible'] === 'Eléctrico') ? 'selected' : ''; ?>>Eléctrico</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Campos específicos para Motocicleta -->
                <div id="fields_motocicleta" class="border-top border-secondary border-opacity-20 my-3 pt-3" style="display: none;">
                    <h6 class="text-muted mb-3"><i class="bi bi-bicycle me-1"></i>Detalles de Motocicleta</h6>
                    <div class="row">
                        <div class="col-6 mb-3">
                            <label for="cilindrada" class="glass-label">Cilindrada (cc)</label>
                            <input type="text" class="form-control glass-input" id="cilindrada" name="cilindrada" placeholder="Ej. 250cc" value="<?php echo htmlspecialchars($_POST['cilindrada'] ?? ''); ?>">
                        </div>
                        <div class="col-6 mb-3">
                            <label for="tipo_moto" class="glass-label">Estilo</label>
                            <select class="form-select glass-input" id="tipo_moto" name="tipo_moto">
                                <option value="Scooter" <?php echo (isset($_POST['tipo_moto']) && $_POST['tipo_moto'] === 'Scooter') ? 'selected' : ''; ?>>Scooter</option>
                                <option value="Naked" <?php echo (isset($_POST['tipo_moto']) && $_POST['tipo_moto'] === 'Naked') ? 'selected' : ''; ?>>Naked</option>
                                <option value="Deportiva" <?php echo (isset($_POST['tipo_moto']) && $_POST['tipo_moto'] === 'Deportiva') ? 'selected' : ''; ?>>Deportiva</option>
                                <option value="Cruiser" <?php echo (isset($_POST['tipo_moto']) && $_POST['tipo_moto'] === 'Cruiser') ? 'selected' : ''; ?>>Cruiser</option>
                                <option value="Todo Terreno" <?php echo (isset($_POST['tipo_moto']) && $_POST['tipo_moto'] === 'Todo Terreno') ? 'selected' : ''; ?>>Todo Terreno</option>
                            </select>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn btn-glow-primary w-100 mt-2">
                    <i class="bi bi-save me-2"></i>Registrar y Mostrar
                </button>
            </form>
        </div>
    </div>

    <!-- Resultados -->
    <div class="col-md-7">
        <div class="glass-card p-4 h-100 d-flex flex-column justify-content-between">
            <div>
                <h3 class="mb-4 text-pink"><i class="bi bi-info-circle-fill me-2"></i>Información del Registro</h3>
                
                <?php if ($vehiculoInfo): ?>
                    <div class="table-responsive">
                        <table class="table glass-table text-white">
                            <tbody>
                                <tr>
                                    <th>Categoría</th>
                                    <td>
                                        <span class="badge <?php echo $vehiculoInfo['tipo_objeto'] === 'Automóvil' ? 'badge-indigo' : 'badge-pink'; ?>">
                                            <?php echo htmlspecialchars($vehiculoInfo['tipo_objeto']); ?>
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Placa</th>
                                    <td><span class="badge badge-teal"><?php echo htmlspecialchars($vehiculoInfo['placa']); ?></span></td>
                                </tr>
                                <tr>
                                    <th>Marca</th>
                                    <td><?php echo htmlspecialchars($vehiculoInfo['marca']); ?></td>
                                </tr>
                                <tr>
                                    <th>Modelo (Año)</th>
                                    <td><?php echo htmlspecialchars($vehiculoInfo['modelo']); ?></td>
                                </tr>
                                <tr>
                                    <th>Precio</th>
                                    <td>Q <?php echo number_format($vehiculoInfo['precio'], 2); ?></td>
                                </tr>

                                <!-- Campos condicionales heredados/específicos -->
                                <?php if ($vehiculoInfo['tipo_objeto'] === 'Automóvil'): ?>
                                    <tr>
                                        <th>Tipo de Auto</th>
                                        <td><?php echo htmlspecialchars($vehiculoInfo['tipo_vehiculo']); ?></td>
                                    </tr>
                                    <tr>
                                        <th>Número de Puertas</th>
                                        <td><?php echo htmlspecialchars($vehiculoInfo['numero_puertas']); ?> puertas</td>
                                    </tr>
                                    <tr>
                                        <th>Tipo de Combustible</th>
                                        <td><?php echo htmlspecialchars($vehiculoInfo['tipo_combustible']); ?></td>
                                    </tr>
                                <?php else: ?>
                                    <tr>
                                        <th>Cilindrada</th>
                                        <td><?php echo htmlspecialchars($vehiculoInfo['cilindrada']); ?></td>
                                    </tr>
                                    <tr>
                                        <th>Estilo de Moto</th>
                                        <td><?php echo htmlspecialchars($vehiculoInfo['tipo_moto']); ?></td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="text-center py-5 my-3">
                        <i class="bi bi-truck text-muted fs-1 mb-3 d-block"></i>
                        <h5 class="text-muted">Sin vehículos registrados</h5>
                        <p class="text-muted small px-4">Utilice el formulario de registro para introducir los datos generales y específicos de un automóvil o una motocicleta.</p>
                    </div>
                <?php endif; ?>
            </div>
            
            <div class="mt-4 pt-3 border-top border-secondary border-opacity-20 text-muted small">
                <i class="bi bi-info-circle me-1"></i> La información de la clase padre <code>Vehiculo</code> se combina con la de la clase hija <code>Automovil</code> o <code>Motocicleta</code> en el método <code>mostrarInformacion()</code>.
            </div>
        </div>
    </div>
</div>

<script>
function toggleVehicleFields() {
    const select = document.getElementById('tipo_select');
    const autoFields = document.getElementById('fields_automovil');
    const motoFields = document.getElementById('fields_motocicleta');
    
    if (select.value === 'automovil') {
        autoFields.style.display = 'block';
        motoFields.style.display = 'none';
        
        // Hacer requeridos los campos de auto
        document.getElementById('numero_puertas').required = true;
    } else {
        autoFields.style.display = 'none';
        motoFields.style.display = 'block';
        
        // Quitar requeridos de auto
        document.getElementById('numero_puertas').required = false;
    }
}

// Ejecutar al cargar la página para mantener estado si hubo POST
window.onload = function() {
    toggleVehicleFields();
};
</script>

<?php include '../includes/footer.php'; ?>
