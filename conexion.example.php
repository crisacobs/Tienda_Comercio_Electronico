<?php

$servidor = "localhost";
$usuario = "TU_USUARIO";
$password = "TU_PASSWORD";
$base_datos = "TIENDA";

// Crear conexión con MySQL
$conexion = new mysqli(
    $servidor,
    $usuario,
    $password,
    $base_datos
);

// Comprobar conexión
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

// Configurar caracteres UTF-8
$conexion->set_charset("utf8mb4");

?>
