<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Debug - Crear Cargos y Usuarios</title>
<link rel="stylesheet" href="assets/css/style.css">
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>
<body>
<div class="debug-container">
<h1>Panel de Depuración</h1>

<div class="form-section">
<h3>Crear Nuevo Cargo</h3>
<form method="POST" action="index.php?action=debug_create_cargo">
<div>
<label>ID Cargo (autogenerado)</label>
<input type="text" value="<?= htmlspecialchars($nextCargoId) ?>" readonly disabled style="background:#e9ecef;">
<input type="hidden" name="idcargo" value="<?= htmlspecialchars($nextCargoId) ?>">
</div>
<input type="text" name="cargo_nombre" placeholder="Nombre del cargo" required>
<textarea name="cargo_descri" placeholder="Descripción"></textarea>
<textarea name="cargo_anota" placeholder="Anotaciones"></textarea>
<button type="submit" name="create_cargo">Guardar Cargo</button>
</form>
</div>

<div class="form-section">
<h3>Crear Nuevo Usuario</h3>
<form method="POST" action="index.php?action=debug_create_usuario">
<div>
<label>ID Usuario (autogenerado)</label>
<input type="text" value="<?= htmlspecialchars($nextUsuarioId) ?>" readonly disabled style="background:#e9ecef;">
<input type="hidden" name="idusuario" value="<?= htmlspecialchars($nextUsuarioId) ?>">
</div>
<select name="cargo_idcargo" required>
<option value="">Seleccionar cargo</option>
<?php foreach ($cargos as $cargo): ?>
<option value="<?= htmlspecialchars($cargo['idcargo']) ?>"><?= htmlspecialchars($cargo['cargo_nombre']) ?></option>
<?php endforeach; ?>
</select>
<input type="text" name="usuario_nombre" placeholder="Nombres" required>
<input type="text" name="usuario_apellido" placeholder="Apellidos" required>
<input type="text" name="usuario_dni" placeholder="DNI (será la contraseña)" required>
<textarea name="usuario_anota" placeholder="Anotaciones"></textarea>
<button type="submit" name="create_usuario">Guardar Usuario</button>
</form>
</div>

<p><a href="index.php?action=login">← Volver al login</a></p>
</div>
</body>
</html>
