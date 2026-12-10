<?php
declare(strict_types=1);

require_once 'config/configDB.php';
require_once 'class/Conexion.php';
require_once 'models/ProductoModel.php';

$id = isset($_GET['id']) && is_numeric($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id > 0) {
    $db = new Conexion();
    $productoModel = new ProductoModel($db->getConexion());
    $productoModel->deleteProducto($id);
    $db->cerrarConexion();
}

header('Location: index.php');
exit;
