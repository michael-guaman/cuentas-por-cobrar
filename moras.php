<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Cálculo de Moras</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body { font-family: Arial; background:#f4f6f9; margin:0; }
        .header { background:#1e3c72; color:white; padding:15px; }
        .header a { color:white; text-decoration:none; font-size:18px; }
        .container { padding:30px; }
        .card { background:white; padding:20px; border-radius:12px; max-width:600px; margin:auto; box-shadow:0 4px 10px rgba(0,0,0,0.1); }
        input { width:100%; padding:10px; margin-bottom:10px; border-radius:6px; border:1px solid #ccc; box-sizing: border-box; }
        button { background:#1e3c72; color:white; padding:10px 20px; border:none; border-radius:8px; cursor:pointer; margin-top:5px; }
        button:hover { background:#152e5a; }
        .error { color:red; font-weight:bold; margin-bottom:10px; }
        .resultado { color:#1e3c72; font-size: 1.2em; font-weight:bold; margin-top:15px; padding:10px; background:#eef2f7; border-radius:8px; display:none; }
        hr { margin: 20px 0; border: 0; border-top: 1px solid #ddd; }
        label { font-size: 12px; color: #666; font-weight: bold; }
    </style>
</head>
<body>

<div class="header">
    <a href="index.html"><i class="fas fa-arrow-left"></i> Inicio</a>
</div>

<div class="container">
    <div class="card">
        <h2><i class="fas fa-clock"></i> Cálculo de Mora</h2>

        <div id="mensaje"></div>

        <label>Buscar por Cédula</label>
        <input type="text" id="cedula" placeholder="Ingrese la cédula del cliente">
        <button type="button" onclick="consultar()">
            <i class="fas fa-search"></i> Consultar Deuda
        </button>

        <hr>

        <label>Nombre del Cliente</label>
        <input type="text" id="cliente" placeholder="Nombre completo" readonly>
        
        <label>Monto de la Deuda ($)</label>
        <input type="text" id="monto" placeholder="0.00" readonly>
        
        <label>Días de Retraso</label>
        <input type="text" id="dias" placeholder="0" readonly>
        
        <label>Tasa de Mora Diaria (%)</label>
        <input type="text" id="porcentaje" placeholder="0.00" readonly>

        <div style="display: flex; gap: 10px;">
            <button type="button" onclick="calcular()" style="background: #28a745;">
                <i class="fas fa-calculator"></i> Calcular Total
            </button>
            <button type="button" onclick="limpiar()" style="background: #6c757d;">
                <i class="fas fa-trash"></i> Nueva Consulta
            </button>
        </div>

        <div id="resultado" class="resultado"></div>
    </div>
</div>

<script>
function consultar(){
    let cedula = document.getElementById("cedula").value.trim();
    let mensaje = document.getElementById("mensaje");
    let resultadoDiv = document.getElementById("resultado");

    mensaje.innerHTML = "";
    resultadoDiv.style.display = "none";

    if(!cedula){
        mensaje.innerHTML = "<div class='error'>❌ Por favor, ingrese una cédula válida.</div>";
        return;
    }

    let formData = new FormData();
    formData.append("cedula", cedula);

    // Llamada al PHP buscador
    fetch("buscar_mora.php", {
        method: "POST",
        body: formData
    })
    .then(r => r.json())
    .then(data => {
        if(data.error){
            mensaje.innerHTML = `<div class='error'>❌ ${data.error}</div>`;
            // Limpiar campos si no hay resultados
            document.getElementById("cliente").value = "";
            document.getElementById("monto").value = "";
            document.getElementById("dias").value = "";
            document.getElementById("porcentaje").value = "";
            return;
        }

        // Llenado de campos con la respuesta del servidor
        document.getElementById("cliente").value = data.cliente;
        document.getElementById("monto").value = data.monto;
        document.getElementById("dias").value = data.dias;
        document.getElementById("porcentaje").value = data.porcentaje;
        mensaje.innerHTML = "<div style='color:green; font-weight:bold;'>✅ Datos cargados correctamente.</div>";
    })
    .catch(error => {
        console.error("Error:", error);
        mensaje.innerHTML = "<div class='error'>❌ Error de conexión con el servidor.</div>";
    });
}

function calcular(){
    let monto = parseFloat(document.getElementById("monto").value);
    let dias = parseInt(document.getElementById("dias").value);
    let porcentaje = parseFloat(document.getElementById("porcentaje").value);
    let cliente = document.getElementById("cliente").value;
    let resultadoDiv = document.getElementById("resultado");

    if(!cliente || isNaN(monto)){
        document.getElementById("mensaje").innerHTML = "<div class='error'>❌ Primero debe consultar un cliente con deuda.</div>";
        return;
    }

    // Fórmula: Monto * Porcentaje * Días (Ajusta la fórmula según tu necesidad)
    let interesMora = (monto * (porcentaje / 100) * dias);
    let totalAPagar = (monto + interesMora).toFixed(2);

    resultadoDiv.style.display = "block";
    resultadoDiv.innerHTML = `
        <i class="fas fa-file-invoice-dollar"></i> Resumen:<br>
        <small>Interés por mora:</small> $${interesMora.toFixed(2)}<br>
        <hr>
        Total a Cobrar: $${totalAPagar}
    `;
}

function limpiar(){
    document.querySelectorAll("input").forEach(i => i.value = "");
    document.getElementById("mensaje").innerHTML = "";
    document.getElementById("resultado").style.display = "none";
    document.getElementById("cedula").focus();
}
</script>

</body>
</html>
