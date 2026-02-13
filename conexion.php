<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "cuentas-por-cobrar"; // <--- MIRA QUE EL NOMBRE SEA IGUAL AL DE PHPMYADMIN

$conexion = mysqli_connect($host, $user, $pass, $db);

if (!$conexion) {
    die(json_encode(["exito" => false, "mensaje" => "Error de base de datos"]));
}
?>