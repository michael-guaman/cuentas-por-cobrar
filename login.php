<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Login - Cuentas por Cobrar</title>
<style>
body{
    background:#1e3c72;
    font-family:Arial;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}
.login-box{
    background:white;
    padding:30px;
    width:320px;
    border-radius:10px;
    box-shadow:0 5px 15px rgba(0,0,0,.3);
}
h2{
    text-align:center;
    color:#1e3c72;
}
input{
    width:100%;
    padding:10px;
    margin:10px 0;
}
button{
    width:100%;
    background:#1e3c72;
    color:white;
    padding:10px;
    border:none;
    border-radius:5px;
}
.error{
    color:red;
    text-align:center;
}
</style>
</head>

<body>

<div class="login-box">
<h2>🔐 Iniciar Sesión</h2>

<input type="text" id="usuario" placeholder="Usuario">
<input type="password" id="clave" placeholder="Contraseña">

<button onclick="login()">Ingresar</button>
<div id="mensaje" class="error"></div>
</div>

<script>
function login(){
    let u = document.getElementById("usuario").value;
    let c = document.getElementById("clave").value;
    let msg = document.getElementById("mensaje");

    let fd = new FormData();
    fd.append("usuario", u);
    fd.append("clave", c);

    // ESTA LÍNEA ES LA CLAVE: El nombre debe ser igual al archivo PHP
    fetch("validar_login.php", {
        method: "POST",
        body: fd
    })
    .then(r => r.json())
    .then(data => {
        if(data.exito){
            sessionStorage.setItem("logueado", "true");
            sessionStorage.setItem("usuario", data.usuario);
            sessionStorage.setItem("rol", data.rol);
            window.location.href = "index.php"; // Asegúrate que sea .php
        } else {
            msg.innerText = "❌ Usuario o clave incorrectos";
        }
    })
    .catch(error => {
        msg.innerText = "❌ Error: El archivo validar_login.php no responde";
    });
}
</script>

</body>
</html>
