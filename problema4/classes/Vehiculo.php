<?php

class Vehiculo {
    protected $placa;
    protected $marca;
    protected $modelo;
    protected $precio;

    // Setters
    public function setPlaca($placa) {
        $this->placa = $placa;
    }

    public function setMarca($marca) {
        $this->marca = $marca;
    }

    public function setModelo($modelo) {
        $this->modelo = intval($modelo);
    }

    public function setPrecio($precio) {
        $this->precio = floatval($precio);
    }

    // Getters
    public function getPlaca() {
        return $this->placa;
    }

    public function getMarca() {
        return $this->marca;
    }

    public function getModelo() {
        return $this->modelo;
    }

    public function getPrecio() {
        return $this->precio;
    }

    // Método para mostrar información base
    public function mostrarInformacion() {
        return [
            'placa' => $this->placa,
            'marca' => $this->marca,
            'modelo' => $this->modelo,
            'precio' => $this->precio
        ];
    }
}
