<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Partida de Confirmacion</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f4; padding: 20px; }
        .form-container { max-width: 800px; margin: auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        h2 { text-align: center; color: #333; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input, select, textarea { width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        textarea { resize: vertical; }
        .row { display: flex; gap: 15px; flex-wrap: wrap; }
        .row .form-group { flex: 1; min-width: 150px; }
        button { background-color: #4CAF50; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; width: 100%; }
        button:hover { background-color: #45a049; }
        .message { margin-top: 15px; padding: 10px; border-radius: 4px; display: none; }
        .success { background-color: #dff0d8; color: #3c763d; border: 1px solid #d6e9c6; }
        .error { background-color: #f2dede; color: #a94442; border: 1px solid #ebccd1; }
        @media (max-width: 600px) { .row { flex-direction: column; gap: 0; } }
    </style>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>
<body>
<div class="form-container">
    <h2>Editar Partida de Confirmacion</h2>
    <form id="bautismoForm">
        <input type="hidden" name="idconfirmacion" value="<?= htmlspecialchars($bautismo['idconfirmacion']) ?>">

        <div class="form-group">
            <label>Párroco *</label>
            <select name="confirmacion_parroco" required>
                <option value="">Seleccione un párroco</option>
                <?php foreach ($parrocos as $p): ?>
                    <option value="<?= htmlspecialchars($p['usuario_nombre'] . ' ' . $p['usuario_apellido']) ?>"
                        <?= ($bautismo['confirmacion_parroco'] == ($p['usuario_nombre'] . ' ' . $p['usuario_apellido'])) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($p['usuario_nombre'] . ' ' . $p['usuario_apellido']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label>Parroquia</label>
            <input type="text" name="confirmacion_parroquia" value="<?= htmlspecialchars($bautismo['confirmacion_parroquia'] ?? '') ?>">
        </div>

        <div class="row">
            <div class="form-group">
                <label>Libro de bautismo</label>
                <input type="text" name="confirmacion_libro" maxlength="5" value="<?= htmlspecialchars($bautismo['confirmacion_libro'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label>Fojas</label>
                <input type="text" name="confirmacion_fojas" maxlength="5" value="<?= htmlspecialchars($bautismo['confirmacion_fojas'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label>Número</label>
                <input type="text" name="confirmacion_numero" maxlength="5" value="<?= htmlspecialchars($bautismo['confirmacion_numero'] ?? '') ?>">
            </div>
        </div>

        <div class="row">
            <div class="form-group">
                <label>Nombres del bautizado *</label>
                <input type="text" name="confirmacion_nombres" required value="<?= htmlspecialchars($bautismo['confirmacion_nombres'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label>Apellidos del bautizado *</label>
                <input type="text" name="confirmacion_apellidos" required value="<?= htmlspecialchars($bautismo['confirmacion_apellidos'] ?? '') ?>">
            </div>
        </div>

        <div class="row">
            <div class="form-group">
                <label>Padre (nombres)</label>
                <input type="text" name="confirmacion_padre_nombres" value="<?= htmlspecialchars($bautismo['confirmacion_padre_nombres'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label>Padre (apellidos)</label>
                <input type="text" name="confirmacion_padre_apellidos" value="<?= htmlspecialchars($bautismo['confirmacion_padre_apellidos'] ?? '') ?>">
            </div>
        </div>
        <div class="row">
            <div class="form-group">
                <label>Madre (nombres)</label>
                <input type="text" name="confirmacion_madre_nombres" value="<?= htmlspecialchars($bautismo['confirmacion_madre_nombres'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label>Madre (apellidos)</label>
                <input type="text" name="confirmacion_madre_apellidos" value="<?= htmlspecialchars($bautismo['confirmacion_madre_apellidos'] ?? '') ?>">
            </div>
        </div>

        <div class="row">
            <div class="form-group">
                <label>Lugar de nacimiento</label>
                <input type="text" name="confirmacion_lugar_nacimiento" value="<?= htmlspecialchars($bautismo['confirmacion_lugar_nacimiento'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label>Fecha de nacimiento</label>
                <input type="date" name="confirmacion_fecha_nacimiento" value="<?= htmlspecialchars($bautismo['confirmacion_fecha_nacimiento'] ?? '') ?>">
            </div>
        </div>

        <div class="row">
            <div class="form-group">
                <label>Lugar de bautismo</label>
                <input type="text" name="confirmacion_lugar_bautismo">
            </div>
            <div class="form-group">
                <label>Fecha de bautismo</label>
                <input type="date" name="confirmacion_fecha_bautismo">
            </div>
        </div>

        <div class="form-group">
            <label>Ministro del sacramento</label>
            <input type="text" name="confirmacion_ministro_sacramento" value="<?= htmlspecialchars($bautismo['confirmacion_ministro_sacramento'] ?? '') ?>">
        </div>

        <div class="row">
            <div class="form-group">
                <label>Fecha de la confirmacion</label>
                <input type="date" name="confirmacion_fecha" value="<?= htmlspecialchars($bautismo['confirmacion_fecha'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label>Lugar de la confirmacion</label>
                <input type="text" name="confirmacion_lugar" value="<?= htmlspecialchars($bautismo['confirmacion_lugar'] ?? '') ?>">
            </div>
        </div>

        <div class="row">
            <div class="form-group">
                <label>Padrino</label>
                <input type="text" name="confirmacion_padrino" value="<?= htmlspecialchars($bautismo['confirmacion_padrino'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label>Madrina</label>
                <input type="text" name="confirmacion_madrina" value="<?= htmlspecialchars($bautismo['confirmacion_madrina'] ?? '') ?>">
            </div>
        </div>

        <div class="form-group">
            <label>Notas</label>
            <textarea name="confirmacion_notas" rows="3"><?= htmlspecialchars($bautismo['confirmacion_notas'] ?? '') ?></textarea>
        </div>

        <button type="submit">Actualizar</button>
    </form>
    <div id="message" class="message"></div>
</div>

<script>
$(document).ready(function() {
    $('#bautismoForm').on('submit', function(e) {
        e.preventDefault();
        var formData = $(this).serialize();
        $.ajax({
            url: 'index.php?action=confirmacion_actualizar',
            type: 'POST',
            data: formData,
            dataType: 'text',
            success: function(response) {
                $('#message').removeClass('error').addClass('success').html(response).show();
                if (response.includes('actualizado correctamente')) {
                    setTimeout(function() {
                        window.parent.$('#contentFrame').attr('src', 'index.php?action=confirmacion_listar');
                    }, 1500);
                }
            },
            error: function() {
                $('#message').removeClass('success').addClass('error').html('Error al actualizar el registro.').show();
            }
        });
    });
});
</script>
</body>
</html>
