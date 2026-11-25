<?php


/*
    Archivo: TablaLibros.php
    @autor: Antonio Hernández Gilabert
    @fecha: 
    @Examen: 01 Examen Tema 04 10
    Descripción: Clase TablaLibros, se trata de un array de objetos de la clase Libros.
    Características: POO sin encapsulamiento.
    Atributos:
        - tlibros []
    Métodos: 
        - constructor
        - getCursos()
        - getAsignaturas()
        - addLibros()
        - getIndice_etiquetas_a_nombres()
        - create()
        - getLibroById()
        - getIndiceById()
        - update()
    
    Examen: 01 Examen Tema 04 10
*/

class TablaLibros
{
    public ?array $tLibro;

    public function __construct()
    {
        $this->tLibro = [];
    }

    /*
        Método getCategorias()
        Descripción: Devuelve un array con todas las categorias disponibles.
        Con este array generamos un select dinámico del campo categoria.
        Equivale en base de datos a: SELECT id, categoira FROM categorias ORDER BY id.
    */
    public static function getCategorias(): ?array
    {
        $categorias = [
            'Novela', // 0
            'Informática', // 1
            'Terror', // 2
            'Cinecia Ficción', // 3
            'Aventuras',  // 4
            'Fantasía'   // 5
        ];

        return $categorias;
    }

    /*  
        Método getEtiquetas()
        Descripción: Devuelve un array con todas las etiquetas disponibles.
        Con este array generamos una lista de checkbox dinámico del campo etiquetas.
        Equivale en base de datos a: SELECT id, etiqueta FROM etiquetas ORDER BY id.
    */
    public static function getEtiquetas(): ?array
    {
        $etiquetas = [
            'Best seller',                         // 0
            '1º Edición',                       // 1
            'Última edición',                  // 2
            'Mejor valorados',               // 3
            'Peor valorados',                // 4
            'Libro del año'   // 5

        ];

        return $etiquetas;
    }

    /*
        Método addLibros()
        Descripción: Carga libros de prueba en el array $tLibro
    */
    public function addLibros(): void
    {
        $this->tLibro[] = new Libro(
            1,
            'Programación para novatos',
            new DateTime('2013-12-10'),
            'Paco González',
            [1],
            2,
            189,
            30.59

        );

        $this->tLibro[] = new Libro(
            2,
            'Programación para novatos',
            new DateTime('2013-12-12'),
            'Paco González',
            [1],
            2,
            189,
            30.59

        );

        $this->tLibro[] = new Libro(
            3,
            'Programación para novatos',
            new DateTime('2013-12-10'),
            'Paco González',
            [1],
            2,
            189,
            30.59
        );

        $this->tLibro[] = new Libro(
            4,
            'Programación para novatos',
            new DateTime('2013-12-10'),
            'Paco González',
            [1],
            2,
            189,
            30.59
        );

        $this->tLibro[] = new Libro(
            5,
            'Programación para novatos',
            new DateTime('2013-12-10'),
            'Paco González',
            [1],
            2,
            189,
            30.59
        );
    }

    /*
        Método indice_etiquetas_a_nombres()
        Descripción: Devuelve los indices de las etiquetas a nombres.
     
    */
    public function getIndice_etiquetas_a_nombres(array $indices): array
    {
        $asignaturas = self::getEtiquetas();
        $nombres = [];

        foreach ($indices as $indice) {
            if (isset($asignaturas[$indice])) {
                $nombres[] = $asignaturas[$indice];
            }
        }

        return $nombres;
    }

    /*
        Método create()
        Descripción: Añade un nuevo objeto de la clase Libro al array $tLibro
    */
    public function create(Libro $libro): void
    {
        $this->tLibro[] = $libro;
    }

    /*

    */
    public function getLibroById(int $id): ?Libro
    {
        foreach ($this->tLibro as $libro) {
            if ($libro->id === $id) {
                return $libro;
            }
        }
        return null;
    }

    /*
        Método: getIndiceById()
        Descripción: Devuelve el índice del array de libros a partir de su id
    */
    public function getIndiceById(int $id): ?int
    {
        foreach ($this->tLibro as $indice => $libro) {
            if ($libro->id === $id) {
                return $indice;
            }
        }
        return null;
    }

    /*
        Método: update()
        Descripción: Actualiza un objeto de la clase Libro a partir de su índice
    */
    public function update(int $indice, Libro $libro_actualizado): void
    {
        $this->tLibro[$indice] = $libro_actualizado;
    }
}
