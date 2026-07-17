<?php
$host = "127.0.0.1";
$user = "root";
$pass = "";
$bd = "sistema_educativo";

$conexion = mysql_connect($host, $user, $pass);
if (!$conexion) {
    die("No se pudo conectar al servidor MySQL de EasyPHP/phpMyAdmin: " . mysql_error());
}

if (!mysql_select_db($bd, $conexion)) {
    mysql_query("CREATE DATABASE IF NOT EXISTS " . $bd, $conexion);
    if (!mysql_select_db($bd, $conexion)) {
        die("No se pudo seleccionar o crear la base de datos: " . mysql_error($conexion));
    }
}

mysql_query("SET NAMES utf8", $conexion);
?>
