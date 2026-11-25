<?php

/*
    Controlador: create.php
    Descripción: Añade un nuevo alumno al array de alumnos.
*/

// Cargamos las clases necesarias
require_once __DIR__ . '/class/Alumno.php';
require_once __DIR__ . '/class/TablaAlumno.php';

// Cargamos los detalles del formulario
$nombre = $_POST['nombre'] ?? null;
$apellidos = $_POST['apellidos'] ?? null;
$email = $_POST['email'] ?? null;
$fecha_nacimiento = isset($_POST['fecha_nacimiento']) ? new DateTime($_POST['fecha_nacimiento']) : null;
$curso = isset($_POST['curso']) ? (int) $_POST['curso'] : null;
$asignaturas = $_POST['asignaturas'] ?? [];

// Validación no se hace

// Generar id del nuevo alumno (ya existen del 1 al 6 en addAlumnos)
$id = 7;

// Creamos un nuevo objeto de la clase Alumno
$alumno = new Alumno(
    $id,
    $nombre, 
    $apellidos, 
    $email, 
    $fecha_nacimiento, 
    $curso, 
    $asignaturas
);

// Creamos un objeto de la clase TablaAlumnos
$tabla_alumnos = new TablaAlumnos();

// Cargamos los datos iniciales
$tabla_alumnos->addAlumnos();

// Añadimos el nuevo alumno al array de alumnos
$tabla_alumnos->create($alumno);

// Cargamos los arrays de cursos y asignaturas para la vista
$cursos = TablaAlumnos::getCursos();
$asignaturas = TablaAlumnos::getAsignaturas();

// Cargamos la tabla de alumnos (el atributo público en TablaAlumnos se llama $talumno)
$alumnos = $tabla_alumnos->talumno;

// Cargamos la vista principal de la aplicación
require_once __DIR__ . '/views/index.view.php';
