<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Sistema de Cuentas por Cobrar</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: linear-gradient(135deg, #1e3c72, #2a5298);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .container {
            width: 90%;
            max-width: 1100px;
            background: #ffffff;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 15px 30px rgba(0,0,0,0.3);
        }
        h1 { text-align: center; margin-bottom: 30px; color: #1e3c72; }
        .dashboard {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
        }
        /* Estilo para los enlaces de las cards */
        .dashboard a { text-decoration: none; color: inherit; }
        .card {
            background: #f4f6f9;
            border-radius: 15px;
            padding: 25px;
            text-align: center;
            cursor: pointer;
            transition: 0.3s;
            height: 100%;
            box-sizing: border-box;
        }
        .card:hover {
            transform: translateY(-8px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
            background: #eaf0ff;
        }
        .card i { font-size: 45px; margin-bottom: 15px; color: #2a5298; }
        .card h3 { margin: 10px 0; color: #333; }
        .card p { font-size: 14px; color: #666; }
        footer { text-align: center; margin-top: 25px; color: #555; font-size: 14px; }
        
        /* Responsivo para celulares */
        @media (max-width: 768px) {
            .dashboard { grid-template-columns: repeat(1, 1fr); }
        }
    </style>
</head>
<body>

<div class="container">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:10px;">
        <div style="color:#1e3c72; font-weight:bold;">
            👤 Usuario: <span id="nombreUsuario">Invitado</span>  
            <small>(<span id="rolUsuario">Rol</span>)</small>
        </div>

        <button onclick="cerrarSesion()" style="
            background:#e74c3c;
            color:white;
            border:none;
            padding:8px 14px;
            border-radius:6px;
            cursor:pointer;
            font-weight:bold;
        ">
            <i class="fas fa-sign-out-alt"></i> Cerrar Sesión
        </button>
    </div>

    <h1>📊 Sistema de Cuentas por Cobrar</h1>

    <div class="dashboard">
        <a href="clientes.php">
            <div class="card">
                <i class="fas fa-users"></i>
                <h3>Clientes</h3>
                <p>Registrar y administrar clientes</p>
            </div>
        </a> 

        <a href="cobros.php">
            <div class="card">
                <i class="fas fa-money-bill-wave"></i>
                <h3>Cobros</h3>
                <p>Registrar pagos y abonos</p>
            </div>
        </a>

        <a href="moras.php">
            <div class="card">
                <i class="fas fa-clock"></i>
                <h3>Moras</h3>
                <p>Intereses por días vencidos</p>
            </div>
        </a> 

        <a href="estado_cuenta.php">
            <div class="card">
                <i class="fas fa-file-alt"></i>
                <h3>Estado de Cuenta</h3>
                <p>Detalle por cliente</p>
            </div>
        </a>

        <a href="reportes.php">
            <div class="card">
                <i class="fas fa-chart-bar"></i>
                <h3>Reportes</h3>
                <p>Deudas, pagos y morosos</p>
            </div>
        </a> 
        
        <a href="confirmacion_pago.php">
            <div class="card">
                <i class="fas fa-check-circle"></i>
                <h3>Confirmación de Pago</h3>
                <p>Confirmar y notificar pagos</p>
            </div>
        </a>
    </div>

    <footer>
        © 2026 - Sistema de Cuentas por Cobrar
    </footer>
</div>

<script>
// Verificación por JS (SessionStorage)
if(sessionStorage.getItem("logueado") !== "true"){
    window.location.href = "login.html";
}

document.getElementById("nombreUsuario").innerText = sessionStorage.getItem("usuario") || "Desconocido";
document.getElementById("rolUsuario").innerText = sessionStorage.getItem("rol") || "Usuario";

function cerrarSesion(){
    if(confirm("¿Seguro que deseas cerrar sesión?")){
        sessionStorage.clear();
        window.location.href = "login.html";
    }
}
</script>

</body>
</html>