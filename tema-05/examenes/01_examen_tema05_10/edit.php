<?php

/*
    Controlador: edit.php
    Descripción: Obtiene categorías e ingredientes y muestra el formulario para editar una receta
*/

declare(strict_types=1);

require_once 'config/configDB.php';
require_once 'class/Conexion.php';
require_once 'class/Receta.php';
require_once 'models/RecetaModel.php';

try {
    $db = new Conexion();
    $recetaModel = new RecetaModel($db->getConexion());

    $categorias = method_exists($recetaModel, 'readCategorias')
        ? call_user_func([$recetaModel, 'readCategorias'])
        : [];
    $ingredientes = method_exists($recetaModel, 'obtenerIngredientesReceta')
        ? call_user_func([$recetaModel, 'obtenerIngredientesReceta'])
        : [];
    $dificultades = RecetaModel::DIFICULTADES;
    $receta = new Receta();

    $id = (int) ($_POST['id'] ?? '');
    $titulo = trim($_POST['titulo'] ?? '');
    $descripcion = trim($_POST['descripcion'] ?? '');
    $tiempo_minutos = (int) ($_POST['tiempo_minutos'] ?? 0);
    $raciones = (int) ($_POST['raciones'] ?? 1);
    $dificultad = $_POST['dificultad'] ?? 'facil';
    $categoria_id = (int) ($_POST['categoria_id'] ?? 0);
    $ingredientes_seleccionados = $_POST['ingredientes'] ?? [];

    $receta = new Receta($id, $titulo, $descripcion, $tiempo_minutos, $raciones, $dificultad, $categoria_id);

    require_once __DIR__ . '/views/edit.view.php';
} catch (Exception $e) {
    require_once __DIR__ . '/views/error.view.php';
} finally {
    if (isset($db)) {
        $db = null;
    }
}
