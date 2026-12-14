<?php

/*
    Controlador: update.php (o edit.php)
    Descripción: Recoge los datos del formulario POST y el ID del producto, actualiza en la BD y muestra el listado
*/

declare(strict_types=1);

require_once __DIR__ . '/config/configDB.php';
require_once __DIR__ . '/class/Conexion.php';
require_once __DIR__ . '/class/Producto.php';
require_once __DIR__ . '/models/ProductoModel.php';

// 1. Recoge y valida el ID (desde ?id=X en el action del form, o desde un input hidden POST)
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT)
    ?: filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    header('Location: index.php');
    exit;
}

// 2. Recoge los datos del formulario POST de forma segura
$nombre = $_POST['nombre'] ?? '';
$descripcion = $_POST['descripcion'] ?? '';
$precio = isset($_POST['precio']) ? (float) $_POST['precio'] : 0.0;
$stock = isset($_POST['stock']) ? (int) $_POST['stock'] : 0;
$categoria_id = isset($_POST['categoria_id']) ? (int) $_POST['categoria_id'] : 0;
$etiquetas = $_POST['etiquetas'] ?? [];

// 3. Instancia el objeto Producto PASÁNDOLE EL $id REAL (no null)
$producto = new Producto(
    $id,
    $nombre,
    $descripcion,
    $precio,
    $stock,
    $categoria_id
);

try {
    $db = new Conexion();
    $productoModel = new ProductoModel($db->getConexion());

    if ($productoModel->updateProducto($producto, $etiquetas)) {
        $notify = 'Producto actualizado correctamente';
    } else {
        $error = 'Error al actualizar el producto';
    }

    // Obtiene de nuevo la lista actualizada de productos
    $productos = $productoModel->obtenerProductos();

    require_once __DIR__ . '/views/index.view.php';

} catch (Throwable $e) {
    // Throwable captura tanto Exception como RuntimeException o errores de tipado
    $error = $e->getMessage();
    require_once __DIR__ . '/views/error.view.php';

} finally {
    if (isset($db)) {
        $db = null;
    }
}

