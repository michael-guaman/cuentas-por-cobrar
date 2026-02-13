<?php
include("conexion.php");

$codigo = isset($_POST['codigo']) ? mysqli_real_escape_string($conexion, $_POST['codigo']) : '';

if ($codigo != '') {
    // Buscamos el código en la columna num_transaccion de la tabla cobros
    $sql = "SELECT cliente, monto, fecha_pago FROM cobros WHERE num_transaccion = '$codigo' LIMIT 1";
    $resultado = mysqli_query($conexion, $sql);

    if (mysqli_num_rows($resultado) > 0) {
        $datos = mysqli_fetch_assoc($resultado);
        $respuesta = [
            "valido" => true,
            "mensaje" => "✅ Pago confirmado: " . $datos['cliente'] . " por $" . $datos['monto']
        ];
    } else {
        $respuesta = [
            "valido" => false,
            "mensaje" => "❌ Código inválido o pago no registrado"
        ];
    }
} else {
    $respuesta = ["valido" => false, "mensaje" => "Ingrese un código"];
}

header('Content-Type: application/json');
echo json_encode($respuesta);
?>