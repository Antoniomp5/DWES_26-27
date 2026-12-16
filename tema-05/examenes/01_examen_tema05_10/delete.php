<?php
/*
    Controlador: delete.php
    Descripción: Borra una de las recetas y carga la vista principal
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

    $recetas = $recetaModel->deleteReceta($id);

    require_once __DIR__ . '/views/index.view.php';

} catch (Exception $e) {
    require_once __DIR__ . '/views/error.view.php';

} finally {
    if (isset($db)) {
        $db = null;
    }
}