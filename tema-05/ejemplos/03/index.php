<?php

/**
 * parametros de la conexión
 * 
 * 
 * 
 *  Uso de la clase mysqli_result
 * 
 * perimite mostrar el resultado de una consulta de una base de datos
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
// NO hace falta comprobar si hay errores en la conexion 

// Juego de caracteres en español 
$conexion->set_charset('utf8');
//Consulta a la base de datos
$resultado = $conexion->query('SELECT * FROM productos');

var_dump($resultado);
echo "<br>";

// mostrar el numero de filas
echo  "Numero de filas: " . $resultado->num_rows . "<br>"; 

// Array de resultado
$array_productos = $resultado->fetch_all(MYSQLI_ASSOC);

//
echo "<br>";

print_r($array_productos);

