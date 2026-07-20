<?php

class CuentaBancaria {
    protected $numeroCuenta;
    protected $titular;
    protected $saldo;

    // Setters
    public function setNumeroCuenta($numeroCuenta) {
        $this->numeroCuenta = $numeroCuenta;
    }

    public function setTitular($titular) {
        $this->titular = $titular;
    }

    public function setSaldo($saldo) {
        $this->saldo = floatval($saldo);
    }

    // Getters
    public function getNumeroCuenta() {
        return $this->numeroCuenta;
    }

    public function getTitular() {
        return $this->titular;
    }

    public function getSaldo() {
        return $this->saldo;
    }

    // Mostrar información básica
    public function mostrarInformacion() {
        return [
            'numero_cuenta' => $this->numeroCuenta,
            'titular' => $this->titular,
            'saldo' => $this->saldo
        ];
    }
}
