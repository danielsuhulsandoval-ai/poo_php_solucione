<?php
require_once 'CuentaBancaria.php';

class CuentaCorriente extends CuentaBancaria {
    private $limiteDebitoMensual;
    private $limiteDebitoDiario;

    // Setters
    public function setLimiteDebitoMensual($limiteDebitoMensual) {
        $this->limiteDebitoMensual = floatval($limiteDebitoMensual);
    }

    public function setLimiteDebitoDiario($limiteDebitoDiario) {
        $this->limiteDebitoDiario = floatval($limiteDebitoDiario);
    }

    // Getters
    public function getLimiteDebitoMensual() {
        return $this->limiteDebitoMensual;
    }

    public function getLimiteDebitoDiario() {
        return $this->limiteDebitoDiario;
    }

    // Mostrar información
    public function mostrarInformacion() {
        $infoPadre = parent::mostrarInformacion();
        
        return array_merge($infoPadre, [
            'limite_debito_mensual' => $this->limiteDebitoMensual,
            'limite_debito_diario' => $this->limiteDebitoDiario,
            'tipo_cuenta' => 'Cuenta Corriente'
        ]);
    }
}
