<?php
declare(strict_types=1);

require_once __DIR__ . '/config/configDB.php';
require_once __DIR__ . '/class/Conexion.php';
require_once __DIR__ . '/models/ProductoModel.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    header('Location: index.php');
    exit;
}

try {
    $db = new Conexion();
    $pdo = $db->getConexion(); // Debe devolver una instancia de PDO

    $productoModel = new ProductoModel($pdo);
    $producto = $productoModel->showProducto($id);

    // En PDO la conexión se cierra destruyendo la referencia
    $pdo = null;
    $db = null;

} catch (PDOException $e) {
    // Registrar error en logs en producción
    error_log('Error de base de datos: ' . $e->getMessage());
    header('Location: index.php');
    exit;
}

if (!$producto) {
    header('Location: index.php');
    exit;
}

require_once __DIR__ . '/views/show.view.php';

