<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login - Sistema Parroquial</title>
<link rel="stylesheet" href="assets/css/style.css">
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>
<body>
<div class="login-card">
<div class="logo">
<img src="assets/images/logo.png" alt="Logo de la empresa" style="max-width: 150px;">
</div>
<h2>Bienvenido</h2>
<?php if (isset($_SESSION['error']) && !empty($_SESSION['error'])): ?>
<div class="error"><?= htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?></div>
<?php endif; ?>
<form id="loginForm" method="POST" action="index.php?action=authenticate">
<div class="input-group">
<label for="dni">DNI / Contraseña</label>
<input type="password" name="dni" id="dni" placeholder="Ingrese su DNI" required autofocus>
</div>
<button type="submit" class="btn-login">Ingresar</button>
</form>
</div>
<script src="assets/js/main.js"></script>
</body>
</html>
