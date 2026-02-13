<?php
header('Content-Type: application/json');
include("conexion.php");

// Recibir datos
$u = isset($_POST['usuario']) ? $_POST['usuario'] : '';
$p = isset($_POST['clave']) ? $_POST['clave'] : '';

$sql = "SELECT * FROM usuarios WHERE usuario = '$u' AND password = '$p' LIMIT 1";
$resultado = mysqli_query($conexion, $sql);

if ($resultado && mysqli_num_rows($resultado) > 0) {
    $datos = mysqli_fetch_assoc($resultado);
    echo json_encode([
        "exito" => true,
        "usuario" => $datos['nombre_real'],
        "rol" => $datos['rol']
    ]);
} else {
    echo json_encode([
        "exito" => false,
        "mensaje" => "Credenciales incorrectas"
    ]);
}
?>  