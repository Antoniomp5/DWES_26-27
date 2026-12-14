<?php

/*
    Controlador: filter.php
    Descripción: Filtra los productos según la expresión de búsqueda
    Parámetros en URL (método GET):
        - q o expresion: término a buscar
*/

declare(strict_types=1);

require_once __DIR__ . '/config/configDB.php';
require_once __DIR__ . '/class/Conexion.php';
require_once __DIR__ . '/class/Producto.php';
require_once __DIR__ . '/models/ProductoModel.php';

// Recoger el término de búsqueda (compatible con name="q" o name="expresion")
$expresion = trim((string) ($_GET['q'] ?? $_GET['expresion'] ?? ''));

// Si el buscador se envía vacío, redirigir al listado completo
if ($expresion === '') {
    header('Location: index.php');
    exit;
}

try {
    $db = new Conexion();
    $pdo = $db->getConexion(); // Debe devolver una instancia de PDO

    $productoModel = new ProductoModel($pdo);

    // Devuelve los productos filtrados
    $productos = $productoModel->filterProductos($expresion);

    // Cerrar conexión liberando las referencias antes de cargar la vista
    $pdo = null;
    $db = null;

} catch (PDOException $e) {
    error_log('Error al filtrar productos: ' . $e->getMessage());
    $productos = []; // Evita errores en la vista si falla la consulta
}

require_once __DIR__ . '/views/index.view.php';
