<?php
require_once 'classes/EmpleadoTiempoCompleto.php';
require_once 'classes/EmpleadoPorHoras.php';

$page_title = "Control de Personal";
$personalInfo = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tipo = $_POST['tipo_contrato_select'] ?? 'completo';
    
    if ($tipo === 'completo') {
        $emp = new EmpleadoTiempoCompleto();
        // Propiedades comunes (Clase Padre Empleado)
        $emp->setCodigoEmpleado($_POST['codigo_empleado'] ?? '');
        $emp->setNombre($_POST['nombre'] ?? '');
        $emp->setPuesto($_POST['puesto'] ?? '');
        $emp->setSueldoBase($_POST['sueldo_base'] ?? 0);
        
        // Propiedad específica (Clase Hija Tiempo Completo)
        $emp->setBono($_POST['bono'] ?? 0);
        
        $personalInfo = $emp->mostrarInformacion();
    } else {
        $emp = new EmpleadoPorHoras();
        // Propiedades comunes (Clase Padre Empleado)
        $emp->setCodigoEmpleado($_POST['codigo_empleado'] ?? '');
        $emp->setNombre($_POST['nombre'] ?? '');
        $emp->setPuesto($_POST['puesto'] ?? '');
        $emp->setSueldoBase($_POST['sueldo_base'] ?? 0);
        
        // Propiedades específicas (Clase Hija Por Horas)
        $emp->setHorasTrabajadas($_POST['horas_trabajadas'] ?? 0);
        $emp->setPagoPorHora($_POST['pago_por_hora'] ?? 0);
        
        $personalInfo = $emp->mostrarInformacion();
    }
}

include '../includes/header.php';
?>

<div class="row g-4">
    <!-- Título y Regreso -->
    <div class="col-12 d-flex justify-content-between align-items-center mb-2">
        <div>
            <h1 class="glow-text mb-0"><i class="bi bi-person-workspace me-2"></i>Control de Personal</h1>
            <p class="text-muted mb-0">Gestión de nóminas jerárquica: cálculo diferenciado de sueldo líquido para personal contratado e independiente.</p>
        </div>
        <a href="../index.php" class="btn btn-outline-light border-secondary"><i class="bi bi-arrow-left"></i> Volver al Inicio</a>
    </div>

    <!-- Formulario de Entrada -->
    <div class="col-md-5">
        <div class="glass-card p-4">
            <h3 class="mb-4 text-primary"><i class="bi bi-person-plus-fill me-2"></i>Registrar Personal</h3>
            <form action="index.php" method="POST" id="payrollForm">
                
                <!-- Tipo de Contrato -->
                <div class="mb-3">
                    <label for="tipo_contrato_select" class="glass-label">Esquema de Contratación</label>
                    <select class="form-select glass-input" id="tipo_contrato_select" name="tipo_contrato_select" onchange="togglePayrollFields()" required>
                        <option value="completo" <?php echo (isset($_POST['tipo_contrato_select']) && $_POST['tipo_contrato_select'] === 'completo') ? 'selected' : ''; ?>>🏢 Tiempo Completo</option>
                        <option value="horas" <?php echo (isset($_POST['tipo_contrato_select']) && $_POST['tipo_contrato_select'] === 'horas') ? 'selected' : ''; ?>>⏳ Por Horas / Servicios</option>
                    </select>
                </div>

                <div class="border-top border-secondary border-opacity-20 my-3 pt-3">
                    <h6 class="text-muted mb-3"><i class="bi bi-person-lines-fill me-1"></i>Información Base (Clase Padre Empleado)</h6>
                    
                    <div class="row">
                        <div class="col-6 mb-3">
                            <label for="codigo_empleado" class="glass-label">Código de Empleado</label>
                            <input type="text" class="form-control glass-input" id="codigo_empleado" name="codigo_empleado" placeholder="Ej. EMP-204" required value="<?php echo htmlspecialchars($_POST['codigo_empleado'] ?? ''); ?>">
                        </div>
                        <div class="col-6 mb-3">
                            <label for="nombre" class="glass-label">Nombre Completo</label>
                            <input type="text" class="form-control glass-input" id="nombre" name="nombre" placeholder="Ej. Mario Estrada" required value="<?php echo htmlspecialchars($_POST['nombre'] ?? ''); ?>">
                        </div>
                        <div class="col-6 mb-3">
                            <label for="puesto" class="glass-label">Puesto</label>
                            <input type="text" class="form-control glass-input" id="puesto" name="puesto" placeholder="Ej. Administrador" required value="<?php echo htmlspecialchars($_POST['puesto'] ?? ''); ?>">
                        </div>
                        <div class="col-6 mb-3">
                            <label for="sueldo_base" class="glass-label">Sueldo Base (Q)</label>
                            <input type="number" step="0.01" min="0" class="form-control glass-input" id="sueldo_base" name="sueldo_base" placeholder="0.00" required value="<?php echo htmlspecialchars($_POST['sueldo_base'] ?? ''); ?>">
                        </div>
                    </div>
                </div>

                <!-- Campo específico para Tiempo Completo -->
                <div id="fields_completo" class="border-top border-secondary border-opacity-20 my-3 pt-3">
                    <h6 class="text-muted mb-3"><i class="bi bi-gift me-1"></i>Detalles Tiempo Completo</h6>
                    <div class="mb-3">
                        <label for="bono" class="glass-label">Bono de Productividad (Q)</label>
                        <input type="number" step="0.01" min="0" class="form-control glass-input" id="bono" name="bono" placeholder="Ej. 250.00" value="<?php echo htmlspecialchars($_POST['bono'] ?? ''); ?>">
                    </div>
                </div>

                <!-- Campos específicos para Por Horas -->
                <div id="fields_horas" class="border-top border-secondary border-opacity-20 my-3 pt-3" style="display: none;">
                    <h6 class="text-muted mb-3"><i class="bi bi-clock-history me-1"></i>Detalles por Servicios Extra/Horas</h6>
                    <div class="row">
                        <div class="col-6 mb-3">
                            <label for="horas_trabajadas" class="glass-label">Horas Extra/Extras</label>
                            <input type="number" min="0" class="form-control glass-input" id="horas_trabajadas" name="horas_trabajadas" placeholder="Ej. 25" value="<?php echo htmlspecialchars($_POST['horas_trabajadas'] ?? ''); ?>">
                        </div>
                        <div class="col-6 mb-3">
                            <label for="pago_por_hora" class="glass-label">Pago por Hora (Q)</label>
                            <input type="number" step="0.01" min="0" class="form-control glass-input" id="pago_por_hora" name="pago_por_hora" placeholder="Ej. 40.00" value="<?php echo htmlspecialchars($_POST['pago_por_hora'] ?? ''); ?>">
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn btn-glow-primary w-100 mt-2">
                    <i class="bi bi-wallet2 me-2"></i>Calcular Liquidación
                </button>
            </form>
        </div>
    </div>

    <!-- Resultados -->
    <div class="col-md-7">
        <div class="glass-card p-4 h-100 d-flex flex-column justify-content-between">
            <div>
                <h3 class="mb-4 text-pink"><i class="bi bi-calculator me-2"></i>Cálculo Detallado de Nómina</h3>
                
                <?php if ($personalInfo): ?>
                    <div class="table-responsive">
                        <table class="table glass-table text-white">
                            <tbody>
                                <tr>
                                    <th>Esquema</th>
                                    <td>
                                        <span class="badge <?php echo $personalInfo['tipo_contrato'] === 'Tiempo Completo' ? 'badge-indigo' : 'badge-pink'; ?>">
                                            <?php echo htmlspecialchars($personalInfo['tipo_contrato']); ?>
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Código</th>
                                    <td><span class="badge badge-teal"><?php echo htmlspecialchars($personalInfo['codigo_empleado']); ?></span></td>
                                </tr>
                                <tr>
                                    <th>Empleado</th>
                                    <td><?php echo htmlspecialchars($personalInfo['nombre']); ?></td>
                                </tr>
                                <tr>
                                    <th>Puesto</th>
                                    <td><?php echo htmlspecialchars($personalInfo['puesto']); ?></td>
                                </tr>
                                <tr>
                                    <th>Sueldo Base</th>
                                    <td>Q <?php echo number_format($personalInfo['sueldo_base'], 2); ?></td>
                                </tr>

                                <!-- Campos condicionales según tipo -->
                                <?php if ($personalInfo['tipo_contrato'] === 'Tiempo Completo'): ?>
                                    <tr>
                                        <th>Bono de Productividad</th>
                                        <td class="text-success">+ Q <?php echo number_format($personalInfo['bono'], 2); ?></td>
                                    </tr>
                                <?php else: ?>
                                    <tr>
                                        <th>Horas de Trabajo Extra</th>
                                        <td><?php echo number_format($personalInfo['horas_trabajadas']); ?> horas</td>
                                    </tr>
                                    <tr>
                                        <th>Pago por Hora Extra</th>
                                        <td>Q <?php echo number_format($personalInfo['pago_por_hora'], 2); ?></td>
                                    </tr>
                                    <tr>
                                        <th>Ingreso por Horas</th>
                                        <td class="text-success">+ Q <?php echo number_format($personalInfo['horas_trabajadas'] * $personalInfo['pago_por_hora'], 2); ?></td>
                                    </tr>
                                <?php endif; ?>

                                <!-- Desglose final de sueldo líquido -->
                                <tr class="table-dark bg-opacity-25">
                                    <th>Total Ganado</th>
                                    <td class="text-info fw-bold">Q <?php echo number_format($personalInfo['total_ganado'], 2); ?></td>
                                </tr>
                                <tr>
                                    <th>Descuento IGSS (4.83% del Sueldo Base)</th>
                                    <td class="text-danger">- Q <?php echo number_format($personalInfo['igss'], 2); ?></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- Tarjeta de Sueldo Líquido -->
                    <div class="p-4 rounded-4 mt-4 bg-dark bg-opacity-50 border border-secondary border-opacity-50">
                        <div class="row align-items-center">
                            <div class="col-auto">
                                <div class="bg-success bg-opacity-20 p-3 rounded-circle text-success border border-success border-opacity-25">
                                    <i class="bi bi-wallet2 fs-3"></i>
                                </div>
                            </div>
                            <div class="col">
                                <span class="text-muted d-block uppercase text-xs font-weight-bold">Sueldo Líquido Recibido</span>
                                <span class="fs-2 fw-bold text-teal">Q <?php echo number_format($personalInfo['sueldo_liquido'], 2); ?></span>
                            </div>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="text-center py-5 my-3">
                        <i class="bi bi-file-earmark-spreadsheet text-muted fs-1 mb-3 d-block"></i>
                        <h5 class="text-muted">Sin liquidaciones calculadas</h5>
                        <p class="text-muted small px-4">Utilice el formulario de registro para simular el cálculo de nómina de personal de tiempo completo o personal por horas.</p>
                    </div>
                <?php endif; ?>
            </div>
            
            <div class="mt-4 pt-3 border-top border-secondary border-opacity-20 text-muted small d-flex justify-content-between align-items-center">
                <span><i class="bi bi-info-circle me-1"></i> IGSS: 4.83% calculado exclusivamente sobre el Sueldo Base.</span>
                <span class="badge badge-teal">Tasa: 4.83%</span>
            </div>
        </div>
    </div>
</div>

<script>
function togglePayrollFields() {
    const select = document.getElementById('tipo_contrato_select');
    const completoFields = document.getElementById('fields_completo');
    const horasFields = document.getElementById('fields_horas');
    
    if (select.value === 'completo') {
        completoFields.style.display = 'block';
        horasFields.style.display = 'none';
        
        document.getElementById('bono').required = true;
        document.getElementById('horas_trabajadas').required = false;
        document.getElementById('pago_por_hora').required = false;
    } else {
        completoFields.style.display = 'none';
        horasFields.style.display = 'block';
        
        document.getElementById('bono').required = false;
        document.getElementById('horas_trabajadas').required = true;
        document.getElementById('pago_por_hora').required = true;
    }
}

// Ejecutar al cargar la página para mantener estado si hubo POST
window.onload = function() {
    togglePayrollFields();
};
</script>

<?php include '../includes/footer.php'; ?>
