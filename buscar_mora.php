<?php
// Desactivar cualquier salida de error extraña que ensucie el JSON
error_reporting(0); 
include("conexion.php");

// Verificar que recibimos la cédula
if (isset($_POST['cedula'])) {
    $cedula = mysqli_real_escape_string($conexion, $_POST['cedula']);

    $sql = "SELECT * FROM deudas WHERE cedula = '$cedula' LIMIT 1";
    $resultado = mysqli_query($conexion, $sql);

    if ($resultado && mysqli_num_rows($resultado) > 0) {
        $datos = mysqli_fetch_assoc($resultado);
        
        // Cálculo de días
        $fecha_vencimiento = new DateTime($datos['fecha_vencimiento']);
        $hoy = new DateTime();
        
        $dias_vencidos = 0;
        if ($hoy > $fecha_vencimiento) {
            $diferencia = $hoy->diff($fecha_vencimiento);
            $dias_vencidos = $diferencia->days;
        }

        $respuesta = [
            "cliente" => $datos['cliente'],
            "monto" => $datos['monto_deuda'],
            "dias" => $dias_vencidos,
            "porcentaje" => $datos['porcentaje_mora']
        ];
    } else {
        $respuesta = ["error" => "No se encontró deuda para esta cédula."];
    }
} else {
    $respuesta = ["error" => "No se recibió la cédula."];
}

// Limpiar el buffer y enviar JSON
header('Content-Type: application/json');
echo json_encode($respuesta);
exit;
?>