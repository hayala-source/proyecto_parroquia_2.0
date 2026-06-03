<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formato <?= $formato ?> - Partida de Confirmacion</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f4; padding: 20px; }
        .form-container { max-width: 800px; margin: auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        h2 { text-align: center; color: #333; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input, select, textarea { width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; background-color: #e9ecef; }
        textarea { resize: vertical; }
        .row { display: flex; gap: 15px; flex-wrap: wrap; }
        .row .form-group { flex: 1; min-width: 150px; }
        button { background-color: #2196F3; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; width: 100%; }
        button:hover { background-color: #0b7dda; }
        @media print {
            body { background: white; padding: 0; }
            .form-container { box-shadow: none; padding: 0; }
            button { display: none; }
        }
        @media (max-width: 600px) { .row { flex-direction: column; gap: 0; } }
    </style>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>
<body>
<div class="form-container">
    <h2>Formato <?= $formato ?> - Partida de Confirmacion (Vista previa)</h2>
    <form id="printForm">
        <!-- Párroco -->
        <div class="form-group">
            <label>Párroco</label>
            <select name="confirmacion_parroco" disabled>
                <option value="">Seleccione un párroco</option>
                <?php foreach ($parrocos as $p): ?>
                    <option value="<?= htmlspecialchars($p['usuario_nombre'] . ' ' . $p['usuario_apellido']) ?>"
                        <?= ($bautismo['confirmacion_parroco'] == ($p['usuario_nombre'] . ' ' . $p['usuario_apellido'])) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($p['usuario_nombre'] . ' ' . $p['usuario_apellido']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <!-- Parroquia -->
        <div class="form-group">
            <label>Parroquia</label>
            <input type="text" name="confirmacion_parroquia" value="<?= htmlspecialchars($bautismo['confirmacion_parroquia'] ?? '') ?>" readonly>
        </div>

        <!-- Libro, Fojas, Número -->
        <div class="row">
            <div class="form-group">
                <label>Libro de bautismo</label>
                <input type="text" name="confirmacion_libro" value="<?= htmlspecialchars($bautismo['confirmacion_libro'] ?? '') ?>" readonly>
            </div>
            <div class="form-group">
                <label>Fojas</label>
                <input type="text" name="confirmacion_fojas" value="<?= htmlspecialchars($bautismo['confirmacion_fojas'] ?? '') ?>" readonly>
            </div>
            <div class="form-group">
                <label>Número</label>
                <input type="text" name="confirmacion_numero" value="<?= htmlspecialchars($bautismo['confirmacion_numero'] ?? '') ?>" readonly>
            </div>
        </div>

        <!-- Bautizado -->
        <div class="row">
            <div class="form-group">
                <label>Nombres del bautizado</label>
                <input type="text" name="confirmacion_nombres" value="<?= htmlspecialchars($bautismo['confirmacion_nombres'] ?? '') ?>" readonly>
            </div>
            <div class="form-group">
                <label>Apellidos del bautizado</label>
                <input type="text" name="confirmacion_apellidos" value="<?= htmlspecialchars($bautismo['confirmacion_apellidos'] ?? '') ?>" readonly>
            </div>
        </div>

        <!-- Padres -->
        <div class="row">
            <div class="form-group">
                <label>Padre (nombres)</label>
                <input type="text" name="confirmacion_padre_nombres" value="<?= htmlspecialchars($bautismo['confirmacion_padre_nombres'] ?? '') ?>" readonly>
            </div>
            <div class="form-group">
                <label>Padre (apellidos)</label>
                <input type="text" name="confirmacion_padre_apellidos" value="<?= htmlspecialchars($bautismo['confirmacion_padre_apellidos'] ?? '') ?>" readonly>
            </div>
        </div>
        <div class="row">
            <div class="form-group">
                <label>Madre (nombres)</label>
                <input type="text" name="confirmacion_madre_nombres" value="<?= htmlspecialchars($bautismo['confirmacion_madre_nombres'] ?? '') ?>" readonly>
            </div>
            <div class="form-group">
                <label>Madre (apellidos)</label>
                <input type="text" name="confirmacion_madre_apellidos" value="<?= htmlspecialchars($bautismo['confirmacion_madre_apellidos'] ?? '') ?>" readonly>
            </div>
        </div>

        <!-- Lugar y fecha de nacimiento -->
        <div class="row">
            <div class="form-group">
                <label>Lugar de nacimiento</label>
                <input type="text" name="confirmacion_lugar_nacimiento" value="<?= htmlspecialchars($bautismo['confirmacion_lugar_nacimiento'] ?? '') ?>" readonly>
            </div>
            <div class="form-group">
                <label>Fecha de nacimiento</label>
                <input type="date" name="confirmacion_fecha_nacimiento" value="<?= htmlspecialchars($bautismo['confirmacion_fecha_nacimiento'] ?? '') ?>" readonly>
            </div>
        </div>

        <!-- Ministro del sacramento -->
        <div class="form-group">
            <label>Ministro del sacramento</label>
            <input type="text" name="confirmacion_ministro_sacramento" value="<?= htmlspecialchars($bautismo['confirmacion_ministro_sacramento'] ?? '') ?>" readonly>
        </div>

        <!-- Fecha y lugar del bautismo -->
        <div class="row">
            <div class="form-group">
                <label>Fecha del bautismo</label>
                <input type="date" name="confirmacion_fecha" value="<?= htmlspecialchars($bautismo['confirmacion_fecha'] ?? '') ?>" readonly>
            </div>
            <div class="form-group">
                <label>Lugar del bautismo</label>
                <input type="text" name="confirmacion_lugar" value="<?= htmlspecialchars($bautismo['confirmacion_lugar'] ?? '') ?>" readonly>
            </div>
        </div>

        <!-- Padrinos -->
        <div class="row">
            <div class="form-group">
                <label>Padrino</label>
                <input type="text" name="confirmacion_padrino" value="<?= htmlspecialchars($bautismo['confirmacion_padrino'] ?? '') ?>" readonly>
            </div>
            <div class="form-group">
                <label>Madrina</label>
                <input type="text" name="confirmacion_madrina" value="<?= htmlspecialchars($bautismo['confirmacion_madrina'] ?? '') ?>" readonly>
            </div>
        </div>

        <!-- Notas -->
        <div class="form-group">
            <label>Notas</label>
            <textarea name="confirmacion_notas" rows="3" readonly><?= htmlspecialchars($bautismo['confirmacion_notas'] ?? '') ?></textarea>
        </div>

        <button type="button" id="btnPreimpresion">Pre-impresión</button>
    </form>
</div>

<script>
$(document).ready(function() {
    $('#btnPreimpresion').click(function() {
        var id = <?= json_encode($bautismo['idconfirmacion']) ?>;
        var formato = <?= json_encode($formato) ?>;  // 1 o 2
        window.location.href = 'index.php?action=confirmacion_preimpresion&id=' + id + '&formato=' + formato;
    });
});
</script>
</body>
</html>
