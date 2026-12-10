<?php

/*
    Controlador: order.php
    Descripción: Ordena los productos según el criterio seleccionado
    Parámetros en URL (método GET):
        - criterio: número de columna (1: id, 2: nombre, 3: descripcion, 4: categoria, 5: stock, 6: precio)
*/

declare(strict_types=1);

require_once 'config/configDB.php';
require_once 'class/Conexion.php';
require_once 'class/Producto.php';
require_once 'models/ProductoModel.php';

$criterio = isset($_GET['criterio']) && is_numeric($_GET['criterio']) ? (int) $_GET['criterio'] : 1;

$db = new Conexion();
$productoModel = new ProductoModel($db->getConexion());

// Devuelve un mysqli_result ordenado
$productos = $productoModel->orderProductos($criterio);

require_once __DIR__ . '/views/index.view.php';

$db->cerrarConexion();
