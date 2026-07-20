<?php

class Libro {
    private $isbn;
    private $titulo;
    private $autor;
    private $anioPublicacion;

    // Setters
    public function setIsbn($isbn) {
        $this->isbn = $isbn;
    }

    public function setTitulo($titulo) {
        $this->titulo = $titulo;
    }

    public function setAutor($autor) {
        $this->autor = $autor;
    }

    public function setAnioPublicacion($anioPublicacion) {
        $this->anioPublicacion = intval($anioPublicacion);
    }

    // Getters
    public function getIsbn() {
        return $this->isbn;
    }

    public function getTitulo() {
        return $this->titulo;
    }

    public function getAutor() {
        return $this->autor;
    }

    public function getAnioPublicacion() {
        return $this->anioPublicacion;
    }

    // Método para mostrar toda la información
    public function mostrarInformacion() {
        return [
            'isbn' => $this->isbn,
            'titulo' => $this->titulo,
            'autor' => $this->autor,
            'anio_publicacion' => $this->anioPublicacion
        ];
    }
}
