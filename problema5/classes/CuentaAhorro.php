<?php
require_once 'CuentaBancaria.php';

class CuentaAhorro extends CuentaBancaria {
    private $tasaInteres;

    // Setters
    public function setTasaInteres($tasaInteres) {
        $this->tasaInteres = floatval($tasaInteres);
    }

    // Getters
    public function getTasaInteres() {
        return $this->tasaInteres;
    }

    // Mostrar información
    public function mostrarInformacion() {
        $infoPadre = parent::mostrarInformacion();
        
        return array_merge($infoPadre, [
            'tasa_interes' => $this->tasaInteres,
            'tipo_cuenta' => 'Cuenta de Ahorro'
        ]);
    }
}
