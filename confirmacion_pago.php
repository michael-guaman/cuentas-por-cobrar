<!DOCTYPE html>

<html lang="es">
<head>
<meta charset="UTF-8">
<title>Confirmacion de Pago</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
body { font-family: Arial; background:#f4f6f9; margin:0; }

.header {
    background:#1e3c72;
    color:white;
    padding:15px;
}
.header a {
    color:white;
    text-decoration:none;
    font-size:18px;
}

.container { padding:30px; }

.card {
    background:white;
    padding:25px;
    border-radius:12px;
    max-width:420px;
    margin:auto;
    box-shadow:0 8px 20px rgba(0,0,0,.1);
    text-align:center;
}

h2 {
    color:#1e3c72;
    margin-bottom:20px;
}

/* INPUT MÁS PEQUEÑO */
input{
    width:70%;
    padding:8px;
    margin-top:10px;
    border-radius:6px;
    border:1px solid #ccc;
    text-align:center;
}

/* CONTENEDOR DE BOTONES */
.acciones{
    margin-top:15px;
    display:flex;
    justify-content:center;
    gap:10px;
}

/* BOTONES PEQUEÑOS Y CENTRADOS */
button{
    background:#1e3c72;
    color:white;
    padding:8px 16px;
    border:none;
    border-radius:8px;
    cursor:pointer;
    width:auto;
    font-size:14px;
}

button:hover{
    opacity:0.9;
}

#resultado{
    margin-top:15px;
    font-weight:bold;
    font-size:15px;
}
</style>

</head>

<body>

<div class="header">
    <a href="index.html"><i class="fas fa-arrow-left"></i> Inicio</a>
</div>

<div class="container">
<div class="card">

<h2><i class="fas fa-check-circle"></i> Confirmación de pagos</h2>

<input type="text" id="codigo" placeholder="Ingrese código">

<div class="acciones">
    <button onclick="verificar()">Verificar</button>
    <button onclick="limpiar()">Limpiar</button>
</div>

<p id="resultado"></p>

</div>
</div>

<script>
function verificar(){
    let codigo = document.getElementById("codigo").value.trim();
    let resultado = document.getElementById("resultado");

    if(!codigo) {
        resultado.style.color="orange";
        resultado.innerText="⚠️ Ingrese un código";
        return;
    }

    let fd = new FormData();
    fd.append("codigo", codigo);

    fetch("verificar_transaccion.php", {
        method: "POST",
        body: fd
    })
    .then(r => r.json())
    .then(data => {
        if(data.valido){
            resultado.style.color="green";
            resultado.innerText = data.mensaje;
        } else {
            resultado.style.color="red";
            resultado.innerText = data.mensaje;
        }
    })
    .catch(error => {
        console.error("Error:", error);
        resultado.innerText = "Error al conectar con el servidor";
    });
}
</script>

</body>
</html>
