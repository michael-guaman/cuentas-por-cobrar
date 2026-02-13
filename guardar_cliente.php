<?php
include("conexion.php");

if (isset($_POST['enviar'])) {
    // Recibimos los datos de los "name" del HTML
    $nombre    = $_POST['nombre'];
    $cedula    = $_POST['cedula'];
    $telefono  = $_POST['telefono'];
    $correo    = $_POST['correo'];
    $direccion = $_POST['direccion'];
    $fecha     = $_POST['fecha_registro'];

    // Insertamos en la tabla
    $sql = "INSERT INTO clientes (nombre, cedula, telefono, correo, direccion, fecha_registro) 
            VALUES ('$nombre', '$cedula', '$telefono', '$correo', '$direccion', '$fecha')";

    if (mysqli_query($conexion, $sql)) {
        echo "<script>
                alert('¡Cliente guardado exitosamente!');
                window.location.href='registro_clientes.php'; 
              </script>";
    } else {
        echo "Error: " . mysqli_error($conexion);
    }
}
?>