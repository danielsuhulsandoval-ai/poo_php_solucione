<?php
require_once 'Empleado.php';

class EmpleadoPorHoras extends Empleado {
    private $horasTrabajadas;
    private $pagoPorHora;

    // Setters
    public function setHorasTrabajadas($horasTrabajadas) {
        $this->horasTrabajadas = intval($horasTrabajadas);
    }

    public function setPagoPorHora($pagoPorHora) {
        $this->pagoPorHora = floatval($pagoPorHora);
    }

    // Getters
    public function getHorasTrabajadas() {
        return $this->horasTrabajadas;
    }

    public function getPagoPorHora() {
        return $this->pagoPorHora;
    }

    // Cálculo total ganado: sueldoBase + (horasTrabajadas * pagoPorHora)
    public function calcularTotalGanado() {
        return $this->sueldoBase + ($this->horasTrabajadas * $this->pagoPorHora);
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
            'horas_trabajadas' => $this->horasTrabajadas,
            'pago_por_hora' => $this->pagoPorHora,
            'total_ganado' => $this->calcularTotalGanado(),
            'igss' => $this->calcularIGSS(),
            'sueldo_liquido' => $this->calcularSueldoLiquido(),
            'tipo_contrato' => 'Por Horas'
        ]);
    }
}
