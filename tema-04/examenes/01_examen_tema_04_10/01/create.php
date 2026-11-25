<?php

/*
    Controlador: create.php
    Descripción: Añade un nuevo libro al array de libros.
*/

// Cargamos las clases necesarias
require_once __DIR__ . '/class/Libro.php';
require_once __DIR__ . '/class/TablaLibro.php';

// Cargamos los detalles del formulario
$titulo = $_POST['titulo'] ?? null;
$fecha_publicacion = isset($_POST['fecha_publicacion']) ? new DateTime($_POST['fecha_publicacion']) : null;
$autor = $_POST['autor'] ?? null;
$categoria = isset($_POST['categoria']) ?(int) $_POST['categoria'] : null;
$etiquetas = isset($_POST['etiqueta']) ?? [];
$numero_paginas = $_POST['numero_paginas'] ?? null;
$stock = $_POST['stock'] ?? null;
$precio = isset($_POST['preico']) ?? null;


// Validación no se hace

// Generar id del nuevo libro
$id = 6;

// Creamos un nuevo objeto de la clase Libro
$libros = new Libro(
    $id,
    $titulo,
    $fecha_publicacion,
    $autor,
    $categoria,
    $etiquetas,
    $numero_paginas,
    $stock,
    $precio
);

// Creamos un objeto de la clase Tablalibros
$tabla_libros = new TablaLibros();

// Cargamos los datos iniciales
$tabla_libros ->addLibros();

// Añadimos el nuevo libro al array de libros
$tabla_libros ->create($libros);

// llamamos a los metodos estaticos
$categorias = TablaLibros::getCategorias();
$etiquetas = TablaLibros::getEtiquetas();

// Cargamos la tabla de libros
$libros = $tabla_libros->tLibro;

// Cargamos la vista principal de la aplicación
require_once __DIR__ . '/views/index.view.php';