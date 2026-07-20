<?php

class Empleado {
    protected $codigoEmpleado;
    protected $nombre;
    protected $puesto;
    protected $sueldoBase;

    // Setters
    public function setCodigoEmpleado($codigoEmpleado) {
        $this->codigoEmpleado = $codigoEmpleado;
    }

    public function setNombre($nombre) {
        $this->nombre = $nombre;
    }

    public function setPuesto($puesto) {
        $this->puesto = $puesto;
    }

    public function setSueldoBase($sueldoBase) {
        $this->sueldoBase = floatval($sueldoBase);
    }

    // Getters
    public function getCodigoEmpleado() {
        return $this->codigoEmpleado;
    }

    public function getNombre() {
        return $this->nombre;
    }

    public function getPuesto() {
        return $this->puesto;
    }

    public function getSueldoBase() {
        return $this->sueldoBase;
    }

    // Mostrar información
    public function mostrarInformacion() {
        return [
            'codigo_empleado' => $this->codigoEmpleado,
            'nombre' => $this->nombre,
            'puesto' => $this->puesto,
            'sueldo_base' => $this->sueldoBase
        ];
    }
}
