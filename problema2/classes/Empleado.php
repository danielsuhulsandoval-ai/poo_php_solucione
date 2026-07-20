<?php

class Empleado {
    private $nombre;
    private $puesto;
    private $horasTrabajadas;
    private $pagoPorHora;

    // Setters
    public function setNombre($nombre) {
        $this->nombre = $nombre;
    }

    public function setPuesto($puesto) {
        $this->puesto = $puesto;
    }

    public function setHorasTrabajadas($horasTrabajadas) {
        $this->horasTrabajadas = intval($horasTrabajadas);
    }

    public function setPagoPorHora($pagoPorHora) {
        $this->pagoPorHora = floatval($pagoPorHora);
    }

    // Getters
    public function getNombre() {
        return $this->nombre;
    }

    public function getPuesto() {
        return $this->puesto;
    }

    public function getHorasTrabajadas() {
        return $this->horasTrabajadas;
    }

    public function getPagoPorHora() {
        return $this->pagoPorHora;
    }

    // Cálculo del salario mensual (horasTrabajadas * pagoPorHora)
    public function calcularSalarioMensual() {
        return $this->horasTrabajadas * $this->pagoPorHora;
    }

    // Cálculo del IGSS (4.83% del salario mensual)
    public function calcularIGSS() {
        return $this->calcularSalarioMensual() * 0.0483;
    }

    // Cálculo del sueldo líquido (salario mensual - IGSS)
    public function calcularSueldoLiquido() {
        return $this->calcularSalarioMensual() - $this->calcularIGSS();
    }

    // Método para mostrar toda la información
    public function mostrarInformacion() {
        return [
            'nombre' => $this->nombre,
            'puesto' => $this->puesto,
            'horas_trabajadas' => $this->horasTrabajadas,
            'pago_por_hora' => $this->pagoPorHora,
            'salario_mensual' => $this->calcularSalarioMensual(),
            'igss' => $this->calcularIGSS(),
            'sueldo_liquido' => $this->calcularSueldoLiquido()
        ];
    }
}
