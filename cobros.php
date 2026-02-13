<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro de Cobros</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body { font-family: Arial; background:#f4f6f9; margin:0; }
        .header { background:#1e3c72; color:white; padding:15px; }
        .header a { color:white; text-decoration:none; font-size:18px; }
        .container { padding:30px; }
        .card { background:white; padding:25px; border-radius:12px; max-width:600px; margin:auto; box-shadow:0 8px 20px rgba(0,0,0,.1); }
        input, select { width:100%; padding:8px; margin-bottom:10px; border-radius:6px; border:1px solid #ccc; box-sizing: border-box; }
        button { background:#1e3c72; color:white; padding:12px; border:none; border-radius:8px; cursor:pointer; width:100%; font-size: 16px; }
        button:hover { background:#152e5a; }
        .transaccion-box{ background:#eef2f7; padding:10px; border-radius:8px; margin-bottom:10px; }
        h2 { text-align: center; color: #1e3c72; }
    </style>
</head>
<body>

<div class="header">
    <a href="index.html"><i class="fas fa-arrow-left"></i> Inicio</a>
</div>

<div class="container">
    <div class="card">
        <h2><i class="fas fa-money-bill-wave"></i> Registro de Cobros</h2>

        <form id="formPago" action="guardar_cobro.php" method="POST">

            <label>Nombre del Cliente</label>
            <input type="text" name="cliente" id="cliente" placeholder="Ej: Juan Pérez" oninput="soloLetras(this)" required>

            <label>Cédula / RUC</label>
            <input type="text" name="cedula" id="cedula" placeholder="1234567890" oninput="soloNumeros(this); asignarFactura()" required>

            <label>Número de Factura</label>
            <input type="text" name="factura" id="factura" placeholder="FAC-000-000" readonly>

            <label>Monto a Pagar</label>
            <input type="text" name="monto" id="monto" placeholder="0.00" oninput="soloNumeros(this)" required>

            <label>Forma de Pago</label>
            <select name="forma" id="forma" onchange="mostrarTransaccion()" required>
                <option value="">Seleccione una opción</option>
                <option value="Efectivo">Efectivo</option>
                <option value="Transferencia">Transferencia</option>
                <option value="Cheque">Cheque</option>
            </select>

            <div id="transaccionContainer"></div>

            <label>Fecha de Pago</label>
            <input type="date" name="fecha" id="fecha" required>

            <button type="submit" name="registrar">
                <i class="fas fa-save"></i> Registrar Pago en Base de Datos
            </button>
        </form>
    </div>
</div>

<script>
// ================= VALIDACIONES =================
function soloLetras(input){
    input.value = input.value.replace(/[^A-Za-zÁÉÍÓÚáéíóúÑñ\s]/g,'');
}

function soloNumeros(input){
    input.value = input.value.replace(/[^0-9.]/g,'');
}

// ================= FACTURA AUTOMÁTICA =================
function asignarFactura(){
    let cedula = document.getElementById("cedula").value.trim();
    if(cedula.length >= 5){
        // Genera un número basado en la cédula + un random para que no se repita
        document.getElementById("factura").value = "FAC-" + cedula.substring(0,3) + "-" + Math.floor(Math.random() * 999);
    } else {
        document.getElementById("factura").value = "";
    }
}

// ================= MOSTRAR TRANSACCIÓN (Aquí agregué el 'name') =================
function mostrarTransaccion(){
    let forma = document.getElementById("forma").value;
    let contenedor = document.getElementById("transaccionContainer");
    contenedor.innerHTML = "";

    if(forma === "") return;

    let prefijo = "";
    let etiqueta = "";

    if(forma === "Efectivo") { prefijo = "REC-"; etiqueta = "Número de recibo"; }
    else if(forma === "Transferencia") { prefijo = "TRF-"; etiqueta = "Código de transferencia"; }
    else if(forma === "Cheque") { prefijo = "CHQ-"; etiqueta = "Número de cheque"; }

    contenedor.innerHTML = `
        <div class="transaccion-box">
            <label>${etiqueta}</label>
            <input type="text" id="transaccion" name="transaccion" readonly value="${prefijo + Math.floor(100000 + Math.random() * 900000)}">
        </div>`;
}

// Poner fecha de hoy por defecto
document.getElementById("fecha").value = new Date().toISOString().split("T")[0];
</script>

</body>
</html>