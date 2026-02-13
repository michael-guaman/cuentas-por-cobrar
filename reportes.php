<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Reporte</title>

<style>
body{
    font-family: Arial, sans-serif;
    background:#f4f6f9;
    margin:0;
}

/* ===== HEADER ===== */
header{
    background:#1e3a8a;
    padding:15px 30px;
    display:flex;
    align-items:center;
}

header a{
    color:white;
    text-decoration:none;
    font-weight:bold;
    font-size:16px;
}

header a:hover{
    text-decoration:underline;
}

/* ===== CONTENEDOR ===== */
.contenedor{
    width:90%;
    margin:40px auto;
    background:white;
    padding:30px;
    border-radius:10px;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
}

h1{
    text-align:center;
    color:#1e3a8a;
}

.botones{
    text-align:center;
    margin-bottom:20px;
}

.botones button{
    padding:10px 20px;
    margin:5px;
    border:none;
    background:#2563eb;
    color:white;
    border-radius:5px;
    cursor:pointer;
}

.botones button:hover{
    background:#1d4ed8;
}

table{
    width:100%;
    border-collapse:collapse;
    margin-top:20px;
}

th{
    background:#2563eb;
    color:white;
    padding:10px;
}

td{
    padding:10px;
    text-align:center;
    border-bottom:1px solid #ddd;
}

.pendiente{ color:orange; font-weight:bold; }
.pagado{ color:green; font-weight:bold; }
.vencido{ color:red; font-weight:bold; }

.total-container{
    text-align:right;
    font-weight:bold;
    font-size:18px;
    margin-top:15px;
    display:none;
}
</style>
</head>

<body>

<!-- ===== HEADER CON BOTÓN INICIO ===== -->
<header>
    <a href="index.html">⬅ Inicio</a>
</header>

<div class="contenedor">

<h1>Reporte de Cuentas por Cobrar</h1>

<div style="margin-bottom:20px; text-align:center;">
    <label>Desde:</label>
    <input type="date" id="fechaInicio">

    <label>Hasta:</label>
    <input type="date" id="fechaFin">

    <button onclick="filtrarPorFecha()">Buscar Deudas</button>
</div>

<div class="botones">
    <button onclick="mostrarReporte('total')">Reporte Total</button>
    <button onclick="mostrarReporte('pendiente')">Pendientes</button>
    <button onclick="mostrarReporte('pagado')">Pagados</button>
    <button onclick="mostrarReporte('vencido')">Vencidos</button>
</div>

<table>
<thead>
<tr>
    <th>Cliente</th>
    <th>Cedula</th>
    <th>Factura</th>
    <th>Fecha</th>
    <th>Vencimiento</th>
    <th>Monto</th>
    <th>Estado</th>
</tr>
</thead>
<tbody id="tablaBody">
</tbody>
</table>

<div id="totalGeneral" class="total-container">
    Total por cobrar: $<span id="totalMonto">0</span>
</div>

</div>

<script>

async function cargarDatos(tipo = 'total', inicio = '', fin = '') {
    const tabla = document.getElementById("tablaBody");
    const totalDiv = document.getElementById("totalGeneral");
    const totalSpan = document.getElementById("totalMonto");
    
    tabla.innerHTML = "<tr><td colspan='7'>Cargando datos...</td></tr>";

    try {
        const respuesta = await fetch(`obtener_reporte.php?tipo=${tipo}&inicio=${inicio}&fin=${fin}`);
        const datos = await respuesta.json();

        tabla.innerHTML = "";
        let total = 0;

        if (datos.length === 0) {
            tabla.innerHTML = "<tr><td colspan='7'>No se encontraron registros</td></tr>";
            totalDiv.style.display = "none";
            return;
        }

        datos.forEach(dato => {
            tabla.innerHTML += `
                <tr>
                    <td>${dato.cliente}</td>
                    <td>${dato.cedula}</td>
                    <td>${dato.factura}</td>
                    <td>${dato.fecha}</td>
                    <td>${dato.vencimiento}</td>
                    <td>$${dato.monto.toFixed(2)}</td>
                    <td class="${dato.estado}">
                        ${dato.estado.charAt(0).toUpperCase() + dato.estado.slice(1)}
                    </td>
                </tr>
            `;
            total += dato.monto;
        });

        totalSpan.textContent = total.toFixed(2);
        totalDiv.style.display = "block";

    } catch (error) {
        console.error("Error al cargar reporte:", error);
        tabla.innerHTML = "<tr><td colspan='7'>Error al conectar con el servidor</td></tr>";
    }
}

// Funciones de los botones
function mostrarReporte(tipo) {
    cargarDatos(tipo);
}

function filtrarPorFecha() {
    const inicio = document.getElementById("fechaInicio").value;
    const fin = document.getElementById("fechaFin").value;

    if (!inicio || !fin) {
        alert("Seleccione ambas fechas");
        return;
    }
    cargarDatos('total', inicio, fin);
}

// Cargar por defecto al abrir
cargarDatos('total');

</script>

</body>
</html>
