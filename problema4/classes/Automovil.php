<?php
require_once 'Vehiculo.php';

class Automovil extends Vehiculo {
    private $tipoVehiculo;
    private $numeroPuertas;
    private $tipoCombustible;

    // Setters
    public function setTipoVehiculo($tipoVehiculo) {
        $this->tipoVehiculo = $tipoVehiculo;
    }

    public function setNumeroPuertas($numeroPuertas) {
        $this->numeroPuertas = intval($numeroPuertas);
    }

    public function setTipoCombustible($tipoCombustible) {
        $this->tipoCombustible = $tipoCombustible;
    }

    // Getters
    public function getTipoVehiculo() {
        return $this->tipoVehiculo;
    }

    public function getNumeroPuertas() {
        return $this->numeroPuertas;
    }

    public function getTipoCombustible() {
        return $this->tipoCombustible;
    }

    // Mostrar información (incluye información de la clase padre)
    public function mostrarInformacion() {
        $infoPadre = parent::mostrarInformacion();
        
        return array_merge($infoPadre, [
            'tipo_vehiculo' => $this->tipoVehiculo,
            'numero_puertas' => $this->numeroPuertas,
            'tipo_combustible' => $this->tipoCombustible,
            'tipo_objeto' => 'Automóvil'
        ]);
    }
}
