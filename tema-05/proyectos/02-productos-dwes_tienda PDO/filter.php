<?php

/*
    Controlador: filter.php
    Descripción: Filtra los productos según la expresión de búsqueda
    Parámetros en URL (método GET):
        - q o expresion: término a buscar
*/

declare(strict_types=1);

require_once 'config/configDB.php';
require_once 'class/Conexion.php';
require_once 'class/Producto.php';
require_once 'models/ProductoModel.php';

// Recoger el término de búsqueda (compatible con name="q" o name="expresion")
$expresion = trim((string) ($_GET['q'] ?? $_GET['expresion'] ?? ''));

// Si el buscador se envía vacío, redirigir al listado completo
if ($expresion === '') {
    header('Location: index.php');
    exit;
}

$db = new Conexion();
$productoModel = new ProductoModel($db->getConexion());

// Devuelve un array asociativo con los productos filtrados
$productos = $productoModel->filterProductos($expresion);

require_once __DIR__ . '/views/index.view.php';

$db->cerrarConexion();
