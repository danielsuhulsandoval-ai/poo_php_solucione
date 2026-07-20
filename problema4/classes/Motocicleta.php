<?php
require_once 'Vehiculo.php';

class Motocicleta extends Vehiculo {
    private $cilindrada;
    private $tipoMoto;

    // Setters
    public function setCilindrada($cilindrada) {
        $this->cilindrada = $cilindrada;
    }

    public function setTipoMoto($tipoMoto) {
        $this->tipoMoto = $tipoMoto;
    }

    // Getters
    public function getCilindrada() {
        return $this->cilindrada;
    }

    public function getTipoMoto() {
        return $this->tipoMoto;
    }

    // Mostrar información (incluye información de la clase padre)
    public function mostrarInformacion() {
        $infoPadre = parent::mostrarInformacion();
        
        return array_merge($infoPadre, [
            'cilindrada' => $this->cilindrada,
            'tipo_moto' => $this->tipoMoto,
            'tipo_objeto' => 'Motocicleta'
        ]);
    }
}
