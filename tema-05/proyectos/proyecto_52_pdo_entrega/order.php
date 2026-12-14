<?php

/*
    Controlador: order.php
    Descripción: Ordena los productos según el criterio seleccionado
    Parámetros en URL (método GET):
        - criterio: número de columna (1: id, 2: nombre, 3: descripcion, 4: categoria, 5: stock, 6: precio)
*/

declare(strict_types=1);

require_once __DIR__ . '/config/configDB.php';
require_once __DIR__ . '/class/Conexion.php';
require_once __DIR__ . '/class/Producto.php';
require_once __DIR__ . '/models/ProductoModel.php';

// Validar que criterio sea un entero; si no es válido o no existe, por defecto será 1
$criterio = filter_input(INPUT_GET, 'criterio', FILTER_VALIDATE_INT) ?: 1;

try {
    $db = new Conexion();
    $pdo = $db->getConexion(); // Debe devolver una instancia de PDO

    $productoModel = new ProductoModel($pdo);

    // Devuelve un array asociativo u objetos (según configuración de PDO) con los productos ordenados
    $productos = $productoModel->orderProductos($criterio);

    // Cerrar conexión liberando las referencias antes de cargar la vista
    $pdo = null;
    $db = null;

} catch (PDOException $e) {
    error_log('Error al ordenar productos: ' . $e->getMessage());
    $productos = []; // Evita errores en la vista si falla la consulta
}

require_once __DIR__ . '/views/index.view.php';
