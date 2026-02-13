<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Estado de Cuenta</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
body{
    font-family:Arial;
    background:#f4f6f9;
    margin:0;
}

/* HEADER IGUAL QUE CLIENTES */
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
    padding:30px;
}

h2{
    color:#1e3c72;
}

.card{
    background:white;
    border-radius:12px;
    padding:20px;
    margin-bottom:25px;
    box-shadow:0 5px 10px rgba(0,0,0,0.1);
}

.datos{
    display:grid;
    grid-template-columns:repeat(auto-fit, minmax(220px, 1fr));
    gap:15px;
}

input{
    width:100%;
    padding:8px;
    border-radius:6px;
    border:1px solid #ccc;
}

button{
    padding:10px 15px;
    border:none;
    border-radius:8px;
    cursor:pointer;
    background:#1e3c72;
    color:white;
    margin-right:10px;
}

button:hover{
    background:#16305a;
}

table{
    width:100%;
    border-collapse:collapse;
    margin-top:15px;
}

table th, table td{
    border:1px solid #ddd;
    padding:10px;
    text-align:center;
}

table th{
    background:#1e3c72;
    color:white;
}

.verde{color:green;font-weight:bold;}
.rojo{color:red;font-weight:bold;}
.amarillo{color:orange;font-weight:bold;}

.total{
    text-align:right;
    font-size:18px;
    margin-top:15px;
    font-weight:bold;
}

.oculto{display:none;}
</style>
</head>

<body>

<div class="header">
    <a href="index.html">
        <i class="fas fa-arrow-left"></i> Inicio
    </a>
</div>

<div class="container">

<h2><i class="fas fa-file-invoice-dollar"></i> Estado de Cuenta</h2>

<div class="card">
<h3>Consulta Cliente</h3>
<div class="datos">
<input type="text" id="cliente" placeholder="Nombre">
<input type="text" id="cedula" placeholder="Cédula">
<input type="text" id="telefono" placeholder="Teléfono">
<input type="email" id="correo" placeholder="Correo">
</div>
<br>
<button onclick="consultar()">Consultar</button>
<button onclick="limpiar()">Nueva Consulta</button>
</div>

<div id="resultado" class="oculto">

<div class="card">
<h3>Datos Generales del Crédito</h3>
<div class="datos">
<div><b>Fecha Inicio:</b> <span id="fechaInicio"></span></div>
<div><b>Monto Total:</b> $<span id="montoTotal"></span></div>
<div><b>Número Letras:</b> <span id="numLetras"></span></div>
<div><b>Valor Letra:</b> $<span id="valorLetra"></span></div>
</div>
</div>

<div class="card">
<h3>Estado Actual</h3>
<div class="datos">
<div>✅ Pagadas: <span id="pagadas"></span></div>
<div>❌ Pendientes: <span id="pendientes"></span></div>
<div>📅 Vencidas: <span id="vencidas"></span></div>
<div>🔴 Mora Total: $<span id="moraTotal"></span></div>
</div>
</div>

<div class="card">
<h3>Detalle de Letras</h3>
<table>
<thead>
<tr>
<th>#</th>
<th>Fecha Vencimiento</th>
<th>Estado</th>
<th>Días Mora</th>
</tr>
</thead>
<tbody id="tablaLetras"></tbody>
</table>

<div class="total">
Total a pagar hoy: $<span id="totalPagar"></span>
</div>
</div>

</div>
</div>

<script>

function consultar() {
    let cedula = document.getElementById("cedula").value.trim();
    if (!cedula) return alert("Ingrese una cédula");

    let formData = new FormData();
    formData.append("cedula", cedula);

    fetch("buscar_estado.php", {
        method: "POST",
        body: formData
    })
    .then(r => r.json())
    .then(data => {
        if (data.error) {
            alert(data.error);
            return;
        }

        document.getElementById("resultado").classList.remove("oculto");
        document.getElementById("cliente").value = data.cliente;

        // Configuración del crédito
        let fechaInicio = new Date(data.fecha_inicio);
        let montoTotal = parseFloat(data.monto);
        let numeroLetras = parseInt(data.cuotas);
        let valorLetra = montoTotal / numeroLetras;
        let moraDiaria = parseFloat(data.mora_diaria);
        let letrasPagadas = parseInt(data.pagadas);
        let hoy = new Date();
        
        // Llenar cabecera
        document.getElementById("fechaInicio").innerText = data.fecha_inicio;
        document.getElementById("montoTotal").innerText = montoTotal.toFixed(2);
        document.getElementById("numLetras").innerText = numeroLetras;
        document.getElementById("valorLetra").innerText = valorLetra.toFixed(2);

        let vencidas = 0;
        let moraAcumulada = 0;
        let tabla = "";

        for (let i = 1; i <= numeroLetras; i++) {
            let fechaVenc = new Date(fechaInicio);
            fechaVenc.setMonth(fechaInicio.getMonth() + i); // Cuota mensual

            let estado = "";
            let diasMora = 0;
            let clase = "";

            if (i <= letrasPagadas) {
                estado = "Pagada";
                clase = "verde";
            } else {
                if (fechaVenc < hoy) {
                    estado = "Vencida";
                    clase = "rojo";
                    vencidas++;
                    diasMora = Math.floor((hoy - fechaVenc) / (1000 * 60 * 60 * 24));
                    moraAcumulada += diasMora * moraDiaria;
                } else {
                    estado = "Pendiente";
                    clase = "amarillo";
                }
            }

            tabla += `
                <tr>
                    <td>${i}</td>
                    <td>${fechaVenc.toLocaleDateString()}</td>
                    <td class="${clase}">${estado}</td>
                    <td>${diasMora}</td>
                </tr>`;
        }

        document.getElementById("tablaLetras").innerHTML = tabla;
        let pendientes = numeroLetras - letrasPagadas;
        let saldoCapital = pendientes * valorLetra;

        document.getElementById("pagadas").innerText = letrasPagadas;
        document.getElementById("pendientes").innerText = pendientes;
        document.getElementById("vencidas").innerText = vencidas;
        document.getElementById("moraTotal").innerText = moraAcumulada.toFixed(2);
        document.getElementById("totalPagar").innerText = (saldoCapital + moraAcumulada).toFixed(2);
    });
}

function limpiar(){

document.getElementById("cliente").value="";
document.getElementById("cedula").value="";
document.getElementById("telefono").value="";
document.getElementById("correo").value="";

document.getElementById("fechaInicio").innerText="";
document.getElementById("montoTotal").innerText="";
document.getElementById("numLetras").innerText="";
document.getElementById("valorLetra").innerText="";
document.getElementById("pagadas").innerText="";
document.getElementById("pendientes").innerText="";
document.getElementById("vencidas").innerText="";
document.getElementById("moraTotal").innerText="";
document.getElementById("totalPagar").innerText="";
document.getElementById("tablaLetras").innerHTML="";

document.getElementById("resultado").classList.add("oculto");

document.getElementById("cliente").focus();
}

</script>

</body>
</html>
