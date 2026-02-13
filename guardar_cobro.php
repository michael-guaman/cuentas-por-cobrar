<?php
// 1. Forzar que se muestren los errores si algo falla
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// 2. Incluir la conexión
include("conexion.php");

// 3. Verificar si se recibieron datos por POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Recoger los datos (usando isset para evitar errores de 'índice indefinido')
    $cliente     = isset($_POST['cliente']) ? $_POST['cliente'] : 'Sin nombre';
    $cedula      = isset($_POST['cedula']) ? $_POST['cedula'] : '0000000000';
    $factura     = isset($_POST['factura']) ? $_POST['factura'] : 'S/N';
    $monto       = isset($_POST['monto']) ? $_POST['monto'] : 0;
    $forma       = isset($_POST['forma']) ? $_POST['forma'] : 'No definida';
    $fecha       = isset($_POST['fecha']) ? $_POST['fecha'] : date('Y-m-d');
    $transaccion = isset($_POST['transaccion']) ? $_POST['transaccion'] : 'N/A';

    // 4. Preparar la consulta SQL (fíjate que los nombres coincidan con tu tabla 'cobros')
    $sql = "INSERT INTO cobros (cliente, cedula, factura, monto, forma_pago, num_transaccion, fecha_pago) 
            VALUES ('$cliente', '$cedula', '$factura', '$monto', '$forma', '$transaccion', '$fecha')";

    // 5. Ejecutar y verificar
    if (mysqli_query($conexion, $sql)) {
        // Si funciona, lanza una alerta y regresa al formulario
        echo "<script>
                alert('✅ ¡Cobro registrado con éxito!');
                window.location.href='cobros.php'; 
              </script>";
    } else {
        // Si hay error en el SQL, aquí te dirá exactamente qué pasó
        echo "❌ Error de SQL: " . mysqli_error($conexion);
    }

} else {
    echo "⚠️ No se recibió ninguna información. Asegúrate de enviar el formulario correctamente.";
}
?>