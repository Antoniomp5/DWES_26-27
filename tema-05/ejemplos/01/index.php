<?php

/**
 * parametros de la conexión
 * 
 * 
 * 
 * 
 * 
 *
 * 
 * 
 * 
 *  
 */

$conexion = mysqli_connect('localhost', 'user_dwes_tienda', '123456', 'dwes_tienda');
$resultado = mysqli_query($conexion, 'SELECT * FROM productos');

var_dump($resultado);