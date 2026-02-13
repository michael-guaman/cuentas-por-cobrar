<?php
include("conexion.php");

$cedula = $_POST['cedula'];

$sql = "SELECT * FROM deudas WHERE cedula = '$cedula' LIMIT 1";
$resultado = mysqli_query($conexion, $sql);

if ($resultado && mysqli_num_rows($resultado) > 0) {
    $datos = mysqli_fetch_assoc($resultado);
    
    // Enviamos todo lo necesario para que el JS haga los cálculos
    $respuesta = [
        "cliente" => $datos['cliente'],
        "monto" => $datos['monto_deuda'],
        "cuotas" => $datos['numero_cuotas'],
        "pagadas" => $datos['cuotas_pagadas'],
        "fecha_inicio" => $datos['fecha_inicio'],
        "mora_diaria" => $datos['porcentaje_mora'] // Usaremos este valor como $ diario
    ];
} else {
    $respuesta = ["error" => "No se encontró historial para esta cédula."];
}

header('Content-Type: application/json');
echo json_encode($respuesta);
?>