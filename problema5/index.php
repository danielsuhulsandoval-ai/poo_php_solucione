<?php
require_once 'classes/CuentaAhorro.php';
require_once 'classes/CuentaCorriente.php';

$page_title = "Sistema Bancario";
$cuentaInfo = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tipo = $_POST['tipo_cuenta_select'] ?? 'ahorro';
    
    if ($tipo === 'ahorro') {
        $cuenta = new CuentaAhorro();
        // Propiedades comunes
        $cuenta->setNumeroCuenta($_POST['numero_cuenta'] ?? '');
        $cuenta->setTitular($_POST['titular'] ?? '');
        $cuenta->setSaldo($_POST['saldo'] ?? 0);
        
        // Propiedad específica
        $cuenta->setTasaInteres($_POST['tasa_interes'] ?? 0);
        
        $cuentaInfo = $cuenta->mostrarInformacion();
    } else {
        $cuenta = new CuentaCorriente();
        // Propiedades comunes
        $cuenta->setNumeroCuenta($_POST['numero_cuenta'] ?? '');
        $cuenta->setTitular($_POST['titular'] ?? '');
        $cuenta->setSaldo($_POST['saldo'] ?? 0);
        
        // Propiedades específicas
        $cuenta->setLimiteDebitoMensual($_POST['limite_debito_mensual'] ?? 0);
        $cuenta->setLimiteDebitoDiario($_POST['limite_debito_diario'] ?? 0);
        
        $cuentaInfo = $cuenta->mostrarInformacion();
    }
}

include '../includes/header.php';
?>

<div class="row g-4">
    <!-- Título y Regreso -->
    <div class="col-12 d-flex justify-content-between align-items-center mb-2">
        <div>
            <h1 class="glow-text mb-0"><i class="bi bi-bank me-2"></i>Sistema Bancario</h1>
            <p class="text-muted mb-0">Demostración de jerarquía de clases financieras en PHP: Cuentas de Ahorro y Cuentas Corrientes.</p>
        </div>
        <a href="../index.php" class="btn btn-outline-light border-secondary"><i class="bi bi-arrow-left"></i> Volver al Inicio</a>
    </div>

    <!-- Formulario de Entrada -->
    <div class="col-md-5">
        <div class="glass-card p-4">
            <h3 class="mb-4 text-primary"><i class="bi bi-wallet-fill me-2"></i>Registrar Cuenta</h3>
            <form action="index.php" method="POST" id="accountForm">
                
                <!-- Tipo de Cuenta -->
                <div class="mb-3">
                    <label for="tipo_cuenta_select" class="glass-label">Tipo de Cuenta Bancaria</label>
                    <select class="form-select glass-input" id="tipo_cuenta_select" name="tipo_cuenta_select" onchange="toggleAccountFields()" required>
                        <option value="ahorro" <?php echo (isset($_POST['tipo_cuenta_select']) && $_POST['tipo_cuenta_select'] === 'ahorro') ? 'selected' : ''; ?>>💰 Cuenta de Ahorro</option>
                        <option value="corriente" <?php echo (isset($_POST['tipo_cuenta_select']) && $_POST['tipo_cuenta_select'] === 'corriente') ? 'selected' : ''; ?>>💳 Cuenta Corriente</option>
                    </select>
                </div>

                <div class="border-top border-secondary border-opacity-20 my-3 pt-3">
                    <h6 class="text-muted mb-3"><i class="bi bi-card-checklist me-1"></i>Datos de Cuenta (Clase Padre)</h6>
                    
                    <div class="mb-3">
                        <label for="numero_cuenta" class="glass-label">Número de Cuenta</label>
                        <input type="text" class="form-control glass-input" id="numero_cuenta" name="numero_cuenta" placeholder="Ej. 123-456789-0" required value="<?php echo htmlspecialchars($_POST['numero_cuenta'] ?? ''); ?>">
                    </div>
                    <div class="mb-3">
                        <label for="titular" class="glass-label">Nombre del Titular (Dueño)</label>
                        <input type="text" class="form-control glass-input" id="titular" name="titular" placeholder="Ej. Brenda Rodríguez" required value="<?php echo htmlspecialchars($_POST['titular'] ?? ''); ?>">
                    </div>
                    <div class="mb-3">
                        <label for="saldo" class="glass-label">Saldo Inicial (Q)</label>
                        <input type="number" step="0.01" min="0" class="form-control glass-input" id="saldo" name="saldo" placeholder="0.00" required value="<?php echo htmlspecialchars($_POST['saldo'] ?? ''); ?>">
                    </div>
                </div>

                <!-- Campo específico para Cuenta de Ahorro -->
                <div id="fields_ahorro" class="border-top border-secondary border-opacity-20 my-3 pt-3">
                    <h6 class="text-muted mb-3"><i class="bi bi-percent me-1"></i>Detalles de Ahorro</h6>
                    <div class="mb-3">
                        <label for="tasa_interes" class="glass-label">Tasa de Interés Anual (%)</label>
                        <input type="number" step="0.01" min="0" max="100" class="form-control glass-input" id="tasa_interes" name="tasa_interes" placeholder="Ej. 4.50" value="<?php echo htmlspecialchars($_POST['tasa_interes'] ?? ''); ?>">
                    </div>
                </div>

                <!-- Campos específicos para Cuenta Corriente -->
                <div id="fields_corriente" class="border-top border-secondary border-opacity-20 my-3 pt-3" style="display: none;">
                    <h6 class="text-muted mb-3"><i class="bi bi-shield-lock me-1"></i>Detalles de Corriente (Límites de Débito)</h6>
                    <div class="row">
                        <div class="col-6 mb-3">
                            <label for="limite_debito_diario" class="glass-label">Límite Diario (Q)</label>
                            <input type="number" step="0.01" min="0" class="form-control glass-input" id="limite_debito_diario" name="limite_debito_diario" placeholder="Ej. 5000.00" value="<?php echo htmlspecialchars($_POST['limite_debito_diario'] ?? ''); ?>">
                        </div>
                        <div class="col-6 mb-3">
                            <label for="limite_debito_mensual" class="glass-label">Límite Mensual (Q)</label>
                            <input type="number" step="0.01" min="0" class="form-control glass-input" id="limite_debito_mensual" name="limite_debito_mensual" placeholder="Ej. 50000.00" value="<?php echo htmlspecialchars($_POST['limite_debito_mensual'] ?? ''); ?>">
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn btn-glow-primary w-100 mt-2">
                    <i class="bi bi-shield-check me-2"></i>Registrar Cuenta
                </button>
            </form>
        </div>
    </div>

    <!-- Resultados -->
    <div class="col-md-7">
        <div class="glass-card p-4 h-100 d-flex flex-column justify-content-between">
            <div>
                <h3 class="mb-4 text-pink"><i class="bi bi-wallet2 me-2"></i>Detalles del Registro Bancario</h3>
                
                <?php if ($cuentaInfo): ?>
                    <div class="table-responsive">
                        <table class="table glass-table text-white">
                            <tbody>
                                <tr>
                                    <th>Tipo de Cuenta</th>
                                    <td>
                                        <span class="badge <?php echo $cuentaInfo['tipo_cuenta'] === 'Cuenta de Ahorro' ? 'badge-teal' : 'badge-indigo'; ?>">
                                            <?php echo htmlspecialchars($cuentaInfo['tipo_cuenta']); ?>
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Titular</th>
                                    <td><?php echo htmlspecialchars($cuentaInfo['titular']); ?></td>
                                </tr>
                                <tr>
                                    <th>Número de Cuenta</th>
                                    <td><span class="badge badge-indigo"><?php echo htmlspecialchars($cuentaInfo['numero_cuenta']); ?></span></td>
                                </tr>
                                <tr>
                                    <th>Saldo de Cuenta</th>
                                    <td class="fs-4 fw-bold text-teal">Q <?php echo number_format($cuentaInfo['saldo'], 2); ?></td>
                                </tr>

                                <!-- Campos condicionales heredados/específicos -->
                                <?php if ($cuentaInfo['tipo_cuenta'] === 'Cuenta de Ahorro'): ?>
                                    <tr>
                                        <th>Tasa de Interés</th>
                                        <td><?php echo number_format($cuentaInfo['tasa_interes'], 2); ?>% Anual</td>
                                    </tr>
                                <?php else: ?>
                                    <tr>
                                        <th>Límite de Débito Diario</th>
                                        <td class="text-warning">Q <?php echo number_format($cuentaInfo['limite_debito_diario'], 2); ?></td>
                                    </tr>
                                    <tr>
                                        <th>Límite de Débito Mensual</th>
                                        <td class="text-warning">Q <?php echo number_format($cuentaInfo['limite_debito_mensual'], 2); ?></td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="text-center py-5 my-3">
                        <i class="bi bi-cash-coin text-muted fs-1 mb-3 d-block"></i>
                        <h5 class="text-muted">Sin cuentas bancarias registradas</h5>
                        <p class="text-muted small px-4">Utilice el formulario de registro para simular una cuenta de ahorros o cuenta corriente bancaria.</p>
                    </div>
                <?php endif; ?>
            </div>
            
            <div class="mt-4 pt-3 border-top border-secondary border-opacity-20 text-muted small">
                <i class="bi bi-info-circle me-1"></i> La información de la clase padre <code>CuentaBancaria</code> se combina con la de la clase hija <code>CuentaAhorro</code> o <code>CuentaCorriente</code> en el método <code>mostrarInformacion()</code>.
            </div>
        </div>
    </div>
</div>

<script>
function toggleAccountFields() {
    const select = document.getElementById('tipo_cuenta_select');
    const ahorroFields = document.getElementById('fields_ahorro');
    const corrienteFields = document.getElementById('fields_corriente');
    
    if (select.value === 'ahorro') {
        ahorroFields.style.display = 'block';
        corrienteFields.style.display = 'none';
        
        document.getElementById('tasa_interes').required = true;
        document.getElementById('limite_debito_diario').required = false;
        document.getElementById('limite_debito_mensual').required = false;
    } else {
        ahorroFields.style.display = 'none';
        corrienteFields.style.display = 'block';
        
        document.getElementById('tasa_interes').required = false;
        document.getElementById('limite_debito_diario').required = true;
        document.getElementById('limite_debito_mensual').required = true;
    }
}

// Ejecutar al cargar la página para mantener estado si hubo POST
window.onload = function() {
    toggleAccountFields();
};
</script>

<?php include '../includes/footer.php'; ?>
