<?php

/*
    controladdor: edit.php
    
    descripción: muestra el formulario de edición de un artículo y procesa la actualización del mismo.

    parámetro  GET:
        - id: identificador del artículo a editar.
*/

// Cargar clases
require_once __DIR__ . '/class/Alumno.php';
require_once __DIR__ . '/class/TablaAlumno.php';

// Models - no lo necesitamos NO BASE DE DATOS

// 2. Obtener el id de la URL
$id = isset($_GET['id']) ? (int) $_GET['id'] : null;

// 3. Crear objeto TablaAlumnos y cargar datos iniciales
$tabla_alumnos = new TablaAlumnos();
$tabla_alumnos->addAlumnos();

// 4. Buscar el alumno por su ID (o índice, según lo que pases en index.view.php)
$indice = $tabla_alumnos->getIndiceById($id);

if ($indice !== null) {
    $alumno = $tabla_alumnos->talumno[$indice];
} else {
    echo "Alumno no encontrado.";
    exit;
}

// 4. Obtener el array de cursos - es  metodo estático, no necesitamos crear un objeto de la clase TablaAlumnos
$cursos = TablaAlumnos::getCursos();

// 5. Obtener el array de asignaturas - es  metodo estático, no necesitamos crear un objeto de la clase TablasAlumnos
$asignaturas = TablaAlumnos::getAsignaturas();

// Views
require_once __DIR__ . '/views/edit.view.php';

