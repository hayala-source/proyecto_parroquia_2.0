<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
<title>Dashboard - Sistema Parroquial</title>
<link rel="stylesheet" href="assets/css/style.css">
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>
<body>
<div class="dashboard-container">
<!-- HEADER -->
<header class="dashboard-header">
<div class="user-info">
<span class="user-name">👤 <?= htmlspecialchars($user['usuario_nombre'] . ' ' . $user['usuario_apellido']) ?></span>
<span class="user-role">(<?= htmlspecialchars($cargoNombre) ?>)</span>
<span class="current-date">📅 <?= date('d/m/Y H:i:s') ?></span>
</div>
<div class="welcome-msg">
Bienvenido al sistema de administración de partidas
</div>
<button id="logoutBtn" class="logout-btn">Cerrar Sesión</button>
</header>

<!-- BARRA DE NAVEGACIÓN -->
<nav class="navbar">
<div class="menu-toggle" id="mobile-menu">
<span class="bar"></span>
<span class="bar"></span>
<span class="bar"></span>
</div>
<ul class="nav-menu" id="nav-menu">
<?php foreach ($menus as $key => $menu): ?>
<li class="nav-item dropdown">
<a href="#" class="dropbtn"><?= htmlspecialchars($menu['label']) ?> ▼</a>
<div class="dropdown-content">
<?php foreach ($menu['options'] as $option): ?>
<a href="#" data-module="<?= $key ?>" data-action="<?= $option['action'] ?>">
<?= htmlspecialchars($option['label']) ?>
</a>
<?php endforeach; ?>
</div>
</li>
<?php endforeach; ?>
</ul>
</nav>

<!-- IFRAME para contenido dinámico -->
<div class="iframe-container">
<iframe id="contentFrame" name="contentFrame" title="Panel de trabajo" src="views/default.php"></iframe>
</div>
</div>

<script src="assets/js/main.js"></script>
<script>
$(document).ready(function() {
    // Manejo de clics en el menú
    $('.dropdown-content a').on('click', function(e) {
        e.preventDefault();
        var module = $(this).data('module');
        var action = $(this).data('action');
        var url;
        if (module === 'reportes') {
            url = 'views/reportes/' + action + '.php';
        } else {
            // Cargar a través del controlador
            url = 'index.php?action=' + module + '_' + action;
        }
        $('#contentFrame').attr('src', url);
    });

    // Cerrar sesión
    $('#logoutBtn').on('click', function() {
        window.location.href = 'index.php?action=logout';
    });

    // Temporizador de inactividad (5 minutos)
    var inactivityTime = 300000; // 5 min
    var timeoutId;

    function resetTimer() {
        clearTimeout(timeoutId);
        timeoutId = setTimeout(logout, inactivityTime);
    }

    function logout() {
        alert('Su sesión ha expirado por inactividad.');
        window.location.href = 'index.php?action=logout';
    }

    window.onload = resetTimer;
    document.onmousemove = resetTimer;
    document.onkeypress = resetTimer;
    document.onscroll = resetTimer;
    document.onclick = resetTimer;
});
</script>
</body>
</html>
