<?php
$servidor = "localhost";
$usuario = "root";
$password = "";
$db_nombre = "concesionario_nissan_db"; // El nombre de tu base de datos

$conexion = new mysqli($servidor, $usuario, $password, $db_nombre);

if ($conexion->connect_error) {
    die("Conexión fallida: " . $conexion->connect_error);
}

// Para que maneje acentos y 'ñ' correctamente
$conexion->set_charset("utf8");
?>