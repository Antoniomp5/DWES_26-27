<?php

/**
 * new.php
 *
 * Muestra el formulario para añadir un nuevo artículo al array de libros. No se guarda en base de datos, solo en memoria.
 *
 * @package    CRUD Libros
 * @author     Antonio Hernández Gilabert
 * @version    1.0
 *
 * Tabla Libros:
 * id
 * titulo
 * fecha_publicacion
 * autor
 * categoria
 * etiquetas
 * numero_paginas
 * stock
 * precio
 */

// Cargar clases
require_once __DIR__ . '/class/Libro.php';
require_once __DIR__ . '/class/TablaLibro.php';

// Models - no lo necesitamos NO BASE DE DATOS

// llamamos a la clase TablaLibros
$tabla_libros = new TablaLibros();

// llamamos a los metodos estaticos
$categorias = TablaLibros::getCategorias();
$etiquetas = TablaLibros::getEtiquetas();

// Views
require_once __DIR__ . '/views/index.view.php';