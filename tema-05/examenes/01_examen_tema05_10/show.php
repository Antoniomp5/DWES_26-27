<?php

/*
    Controlador: show.php
    Descripción: Obtiene categorías e ingredientes y muestra el formulario para mostrar receta
*/

declare(strict_types=1);

require_once 'config/configDB.php';
require_once 'class/Conexion.php';
require_once 'class/Receta.php';
require_once 'models/RecetaModel.php';

$id = (int) ($_POST['id'] ?? '');

$receta = new Receta($id);

try {
    $db = new Conexion();
    $recetaModel = new RecetaModel($db->getConexion());

    $recetas = $recetaModel->showReceta($id);

    require_once __DIR__ . '/views/index.view.php';

} catch (Exception $e) {
    require_once __DIR__ . '/views/error.view.php';

} finally {
    if (isset($db)) {
        $db = null;
    }
}
