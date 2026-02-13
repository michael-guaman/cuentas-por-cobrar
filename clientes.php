<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Clientes</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
body{
    font-family:Arial;
    background:#f4f6f9;
    margin:0;
}

.header{
    background:#1e3c72;
    color:white;
    padding:15px;
    display:flex;
    align-items:center;
}

.header a{
    color:white;
    margin-right:15px;
    font-size:20px;
    text-decoration:none;
}

.container{
    display:flex;
    justify-content:center;
    margin-top:40px;
}

.form-box{
    background:white;
    padding:20px;
    width:460px;
    border-radius:10px;
    box-shadow:0 4px 10px rgba(0,0,0,.1);
}

h2{
    text-align:center;
    color:#1e3c72;
}

h4{
    margin-top:15px;
    font-size:14px;
    color:#555;
}

input, textarea{
    width:100%;
    padding:7px;
    margin:5px 0;
    font-size:13px;
}

textarea{
    resize:none;
    height:60px;
}

.botones{
    display:flex;
    gap:10px;
    margin-top:15px;
}

button{
    background:#1e3c72;
    color:white;
    border:none;
    padding:10px;
    width:100%;
    border-radius:5px;
    cursor:pointer;
}

button.reset{
    background:#6c757d;
}
</style>
</head>

<body>

<div class="header">
    <a href="index.html">
        <i class="fas fa-arrow-left"></i> Inicio
    </a>
</div>

<div class="container">
<div class="form-box">

<h2>👤 Registro de Clientes</h2>

<form action="guardar_cliente.php" method="POST">

    <h4>Datos del Cliente</h4>
    <input type="text" name="nombre" placeholder="Nombre / Razón social" required>
    <input type="text" name="cedula" placeholder="Cedula / RUC" required>

    <h4>Información de Contacto</h4>
    <input type="text" name="telefono" placeholder="Telefono">
    <input type="email" name="correo" placeholder="Correo electronico">
    <textarea name="direccion" placeholder="Direccion"></textarea>

    <h4>Fecha de Registro</h4>
    <input type="date" name="fecha_registro" id="fecha" required>

    <div class="botones">
        <button type="submit" name="enviar">
            <i class="fas fa-save"></i> Guardar Cliente
        </button>

        <button type="reset" class="reset">
            <i class="fas fa-eraser"></i> Limpiar
        </button>
    </div>

</form> </div>
</div>

<script>
// 🔒 Validar que no se pueda elegir una fecha pasada
const hoy = new Date().toISOString().split("T")[0];
document.getElementById("fecha").setAttribute("min", hoy);

// Opcional: poner automáticamente la fecha actual
document.getElementById("fecha").value = hoy;
</script>

</body>
</html>
