<?php

class Producto {
    private $codigo;
    private $nombre;
    private $precio;
    private $existencia;

    // Setters
    public function setCodigo($codigo) {
        $this->codigo = $codigo;
    }

    public function setNombre($nombre) {
        $this->nombre = $nombre;
    }

    public function setPrecio($precio) {
        $this->precio = floatval($precio);
    }

    public function setExistencia($existencia) {
        $this->existencia = intval($existencia);
    }

    // Getters
    public function getCodigo() {
        return $this->codigo;
    }

    public function getNombre() {
        return $this->nombre;
    }

    public function getPrecio() {
        return $this->precio;
    }

    public function getExistencia() {
        return $this->existencia;
    }

    // Método para calcular el valor del inventario
    public function calcularValorInventario() {
        return $this->precio * $this->existencia;
    }

    // Método para mostrar todos los valores registrados
    public function mostrarInformacion() {
        return [
            'codigo' => $this->codigo,
            'nombre' => $this->nombre,
            'precio' => $this->precio,
            'existencia' => $this->existencia,
            'valor_inventario' => $this->calcularValorInventario()
        ];
    }
}
