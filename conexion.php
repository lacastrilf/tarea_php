<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$localhost = "127.0.0.1";
$usuario = "usuario";
$usuariopass = "usuariopass";
$base_de_datos = "mi_base";
$port = 3306;

$mysqli = new mysqli($localhost, $usuario, $usuariopass, $base_de_datos, $port);


if ($mysqli->connect_error) {
    die("Conexión fallida: " . $mysqli->connect_error);
}

?>