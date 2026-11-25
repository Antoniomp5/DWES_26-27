<?php

/*
    fichero: Libro.php
    @autor: Antonio Hernández Gilabert
    @fecha: 
    @Examen: 01 Examen Tema 04 10
*/

/**
 * Clase Libro
 *
 * @description Clase que representa un alumno
 * Caracteristicas: POO sin encapusulamiento.
 * 
 * @abributos:
 *  - $id: Identificador único del artículo.
 *  - $titulo: titulo del libro.
 *  - $fecha_pubicación: fecha de publicación del libro
 *  - $autor: autor del libro
 *  - $categoria: categoria del libro
 *  - $etiquetas: etiquetas del libro
 *  - $numero_paginas: páginas del libro
 *  - $stock: stock del libro
 *  - $precio: precio del libro
 * 
 * 
 */

class Libro
{

    public ?int $id;
    public ?string  $titulo;
    public ?DateTime $fecha_pubicacion;
    public ?string $autor;
    public ?array $categoria;
    public ?array $etiquetas;
    public ?int $numero_paginas;
    public ?int $stock;
    public ?float $precio;

    // Método constructor sin encapsulamiento
    public function __construct(
        ?int $id = null,
        ?string  $titulo = null,
        ?DateTime $fecha_pubicacion = null,
        ?string $autor = null,
        ?array $categoria = null,
        ?int $numero_paginas = null,
        ?int $stock = null,
        ?float $precio = null,
    ) {
        $this->id = $id;
        $this->titulo = $titulo;
        $this->fecha_pubicacion = $fecha_pubicacion;
        $this->autor = $autor;
        $this->categoria = $categoria;
        $this->numero_paginas = $numero_paginas;
        $this->stock = $stock;
        $this->precio = $precio;
        
    }
}
