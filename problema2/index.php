<?php
require_once 'classes/Empleado.php';

$page_title = "Gestión de Empleados";
$empleadoInfo = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $empleado = new Empleado();
    
    $empleado->setNombre($_POST['nombre'] ?? '');
    $empleado->setPuesto($_POST['puesto'] ?? '');
    $empleado->setHorasTrabajadas($_POST['horas_trabajadas'] ?? 0);
    $empleado->setPagoPorHora($_POST['pago_por_hora'] ?? 0);
    
    $empleadoInfo = $empleado->mostrarInformacion();
}

include '../includes/header.php';
?>

<div class="row g-4">
    <!-- Título y Regreso -->
    <div class="col-12 d-flex justify-content-between align-items-center mb-2">
        <div>
            <h1 class="glow-text mb-0"><i class="bi bi-people me-2"></i>Gestión de Empleados</h1>
            <p class="text-muted mb-0">Cálculo de planillas, deducciones de IGSS (4.83%) y sueldo líquido para colaboradores.</p>
        </div>
        <a href="../index.php" class="btn btn-outline-light border-secondary"><i class="bi bi-arrow-left"></i> Volver al Inicio</a>
    </div>

    <!-- Formulario de Entrada -->
    <div class="col-md-5">
        <div class="glass-card p-4">
            <h3 class="mb-4 text-primary"><i class="bi bi-person-fill-add me-2"></i>Registrar Empleado</h3>
            <form action="index.php" method="POST">
                <div class="mb-3">
                    <label for="nombre" class="glass-label">Nombre Completo</label>
                    <input type="text" class="form-control glass-input" id="nombre" name="nombre" placeholder="Ej. Ana Isabel Gómez" required value="<?php echo htmlspecialchars($_POST['nombre'] ?? ''); ?>">
                </div>
                <div class="mb-3">
                    <label for="puesto" class="glass-label">Puesto / Cargo</label>
                    <input type="text" class="form-control glass-input" id="puesto" name="puesto" placeholder="Ej. Diseñadora UI/UX" required value="<?php echo htmlspecialchars($_POST['puesto'] ?? ''); ?>">
                </div>
                <div class="row">
                    <div class="col-6 mb-3">
                        <label for="horas_trabajadas" class="glass-label">Horas Trabajadas</label>
                        <input type="number" min="0" class="form-control glass-input" id="horas_trabajadas" name="horas_trabajadas" placeholder="Ej. 160" required value="<?php echo htmlspecialchars($_POST['horas_trabajadas'] ?? ''); ?>">
                    </div>
                    <div class="col-6 mb-3">
                        <label for="pago_por_hora" class="glass-label">Pago por Hora (Q)</label>
                        <input type="number" step="0.01" min="0" class="form-control glass-input" id="pago_por_hora" name="pago_por_hora" placeholder="Ej. 35.00" required value="<?php echo htmlspecialchars($_POST['pago_por_hora'] ?? ''); ?>">
                    </div>
                </div>
                <button type="submit" class="btn btn-glow-primary w-100 mt-3">
                    <i class="bi bi-calculator-fill me-2"></i>Calcular Salario
                </button>
            </form>
        </div>
    </div>

    <!-- Resultados -->
    <div class="col-md-7">
        <div class="glass-card p-4 h-100 d-flex flex-column justify-content-between">
            <div>
                <h3 class="mb-4 text-pink"><i class="bi bi-wallet2 me-2"></i>Boleta de Pago</h3>
                
                <?php if ($empleadoInfo): ?>
                    <div class="table-responsive">
                        <table class="table glass-table text-white">
                            <tbody>
                                <tr>
                                    <th>Nombre del Empleado</th>
                                    <td><?php echo htmlspecialchars($empleadoInfo['nombre']); ?></td>
                                </tr>
                                <tr>
                                    <th>Puesto</th>
                                    <td><span class="badge badge-indigo"><?php echo htmlspecialchars($empleadoInfo['puesto']); ?></span></td>
                                </tr>
                                <tr>
                                    <th>Horas Laboradas</th>
                                    <td><?php echo number_format($empleadoInfo['horas_trabajadas']); ?> horas</td>
                                </tr>
                                <tr>
                                    <th>Pago por Hora</th>
                                    <td>Q <?php echo number_format($empleadoInfo['pago_por_hora'], 2); ?></td>
                                </tr>
                                <tr>
                                    <th>Salario Mensual Bruto</th>
                                    <td class="text-info fw-bold">Q <?php echo number_format($empleadoInfo['salario_mensual'], 2); ?></td>
                                </tr>
                                <tr>
                                    <th>Deducción IGSS (4.83%)</th>
                                    <td class="text-danger">Q <?php echo number_format($empleadoInfo['igss'], 2); ?></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- Tarjeta de Sueldo Líquido -->
                    <div class="p-4 rounded-4 mt-4 bg-dark bg-opacity-50 border border-secondary border-opacity-50">
                        <div class="row align-items-center">
                            <div class="col-auto">
                                <div class="bg-success bg-opacity-20 p-3 rounded-circle text-success border border-success border-opacity-25">
                                    <i class="bi bi-cash-stack fs-3"></i>
                                </div>
                            </div>
                            <div class="col">
                                <span class="text-muted d-block uppercase text-xs font-weight-bold">Sueldo Líquido Recibido</span>
                                <span class="fs-2 fw-bold text-teal">Q <?php echo number_format($empleadoInfo['sueldo_liquido'], 2); ?></span>
                            </div>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="text-center py-5 my-3">
                        <i class="bi bi-person-badge text-muted fs-1 mb-3 d-block"></i>
                        <h5 class="text-muted">No hay empleado calculado</h5>
                        <p class="text-muted small px-4">Ingrese la información básica del colaborador en el panel izquierdo para calcular el sueldo neto y las retenciones legales correspondientes.</p>
                    </div>
                <?php endif; ?>
            </div>
            
            <div class="mt-4 pt-3 border-top border-secondary border-opacity-20 text-muted small d-flex justify-content-between align-items-center">
                <span><i class="bi bi-info-circle me-1"></i> Descuento del Seguro Social de Guatemala (IGSS).</span>
                <span class="badge badge-teal">Tasa: 4.83%</span>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
