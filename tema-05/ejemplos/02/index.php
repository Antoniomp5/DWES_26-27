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
declare(strict_types=1);
// Realizo la conexión a la base de datos
$conexion = new mysqli('localhost', 'dwes_tienda', '123456', 'dwes_tienda');
// Comprobar la conexión, ya no se usa el if
if ($conexion->connect_errno){
    echo "Error al conectar con la base de datos" . $conexion->connect_errno;
    exit();
} 
// Juego de caracteres en español 
$conexion->set_charset('utf8');
//Consulta a la base de datos
$resultado = $conexion->query('SELECT * FROM productos');

var_dump($resultado);