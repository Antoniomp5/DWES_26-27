<?php

/*
    Controlador: edit.php
    Descripción: Obtiene los datos de un producto existente y muestra el formulario de edición
*/

declare(strict_types=1);

require_once 'config/configDB.php';
require_once 'class/Conexion.php';
require_once 'class/Producto.php';
require_once 'models/ProductoModel.php';

try {
    // 1. Validar que llega el ID del producto por GET
    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
    if (!$id) {
        header('Location: index.php');
        exit;
    }

    // 2. Conectar e instanciar el modelo
    $db = new Conexion();
    $productoModel = new ProductoModel($db->getConexion());

    // 3. Obtener los datos del producto usando el método que ya tienes en ProductoModel
    $producto = $productoModel->showProducto($id);

    // Si no existe el producto, redirigir al listado
    if (!$producto) {
        header('Location: index.php');
        exit;
    }

    // 4. Obtener las listas para los desplegables y checkboxes
    $categorias = $productoModel->obtenerCategorias();
    $etiquetas = $productoModel->obtenerEtiquetas();
    $etiquetasProducto = $productoModel->obtenerEtiquetasProducto($id);

    // 5. Cargar la vista de edición
    require_once __DIR__ . '/views/edit.view.php';

} catch (Exception $e) {
    require_once __DIR__ . '/views/error.view.php';

} finally {
    if (isset($db)) {
        $db = null;
    }
}
