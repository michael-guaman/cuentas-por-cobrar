<?php
include("conexion.php");

$tipo = isset($_GET['tipo']) ? $_GET['tipo'] : 'total';
$inicio = isset($_GET['inicio']) ? $_GET['inicio'] : '';
$fin = isset($_GET['fin']) ? $_GET['fin'] : '';

$sql = "SELECT *, 
        CASE 
            WHEN cuotas_pagadas = numero_cuotas THEN 'pagado'
            WHEN CURDATE() > fecha_vencimiento THEN 'vencido'
            ELSE 'pendiente'
        END AS estado_calculado
        FROM deudas WHERE 1=1";

// Filtro por fecha si se proporcionan
if ($inicio != '' && $fin != '') {
    $sql .= " AND fecha_inicio BETWEEN '$inicio' AND '$fin'";
}

$resultado = mysqli_query($conexion, $sql);
$datos = [];

while ($fila = mysqli_fetch_assoc($resultado)) {
    // Solo filtramos por tipo si no es 'total'
    if ($tipo == 'total' || $fila['estado_calculado'] == $tipo) {
        $datos[] = [
            "cliente" => $fila['cliente'],
            "cedula" => $fila['cedula'],
            "factura" => "FAC-" . $fila['id'], // Generamos un ID de factura
            "fecha" => $fila['fecha_inicio'],
            "vencimiento" => $fila['fecha_vencimiento'],
            "monto" => (float)$fila['monto_deuda'],
            "estado" => $fila['estado_calculado']
        ];
    }
}

header('Content-Type: application/json');
echo json_encode($datos);
?>