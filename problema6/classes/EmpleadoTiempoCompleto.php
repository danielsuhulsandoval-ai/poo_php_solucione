<?php
require_once 'Empleado.php';

class EmpleadoTiempoCompleto extends Empleado {
    private $bono;

    // Setters
    public function setBono($bono) {
        $this->bono = floatval($bono);
    }

    // Getters
    public function getBono() {
        return $this->bono;
    }

    // Cálculo total ganado: sueldoBase + bono
    public function calcularTotalGanado() {
        return $this->sueldoBase + $this->bono;
    }

    // Cálculo del IGSS: 4.83% del sueldoBase
    public function calcularIGSS() {
        return $this->sueldoBase * 0.0483;
    }

    // Cálculo del sueldo líquido: totalGanado - igss
    public function calcularSueldoLiquido() {
        return $this->calcularTotalGanado() - $this->calcularIGSS();
    }

    // Mostrar información (combina padre e hijo)
    public function mostrarInformacion() {
        $infoPadre = parent::mostrarInformacion();
        
        return array_merge($infoPadre, [
            'bono' => $this->bono,
            'total_ganado' => $this->calcularTotalGanado(),
            'igss' => $this->calcularIGSS(),
            'sueldo_liquido' => $this->calcularSueldoLiquido(),
            'tipo_contrato' => 'Tiempo Completo'
        ]);
    }
}
