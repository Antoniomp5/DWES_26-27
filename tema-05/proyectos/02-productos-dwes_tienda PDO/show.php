<?php
declare(strict_types=1);

require_once 'config/configDB.php';
require_once 'class/Conexion.php';
require_once 'models/ProductoModel.php';

$id = isset($_GET['id']) && is_numeric($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id <= 0) {
    header('Location: index.php');
    exit;
}

$db = new Conexion();
$productoModel = new ProductoModel($db->getConexion());
$producto = $productoModel->showProducto($id);
$db->cerrarConexion();

if (!$producto) {
    header('Location: index.php');
    exit;
}

require_once __DIR__ . '/views/show.view.php';
