<?php

/*
    Controlador: delete.php
    Descripción: Elimina un alumno de la tabla a partir de su id y carga la vista principal.
    Parámetro URL (GET):
        - id: identificador del alumno a eliminar.
*/
// Cargar las clases
require_once __DIR__ . '/class/Alumno.php';
require_once __DIR__ . '/class/TablaAlumno.php';

// 1. Obtener el id del alumno desde la URL
$id = isset($_GET['id']) ? (int) $_GET['id'] : null;

// 2. Crear objeto de la clase TablaAlumnos
$tabla_alumnos = new TablaAlumnos();

// 3. Cargar los datos iniciales
$tabla_alumnos->addAlumnos();

// 4. Comprobar que existe el ID
if ($id !== null) {

    // Buscar el índice del alumno
    $indice = $tabla_alumnos->getIndiceById($id);

    // 5. Eliminar si existe
    if ($indice !== null) {
        $tabla_alumnos->delete($indice);
    } else {
        echo "No se ha encontrado el alumno.";
    }

} else {
    echo "No se ha recibido ningún ID.";
}

// 6. Cargar la tabla de alumnos actualizada
$alumnos = $tabla_alumnos->talumno;

// 7. Cargar los cursos y asignaturas para la vista
$cursos = TablaAlumnos::getCursos();
$asignaturas = TablaAlumnos::getAsignaturas();

// 8. Cargar la vista principal
require_once __DIR__ . '/views/index.view.php';
