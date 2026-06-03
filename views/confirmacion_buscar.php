<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buscar Partidas de Confirmacion</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f4; padding: 20px; }
        .container { max-width: 1200px; margin: auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        h2 { text-align: center; color: #333; }
        .search-box { display: flex; gap: 10px; margin-bottom: 20px; justify-content: center; }
        .search-box input { flex: 1; padding: 10px; border: 1px solid #ccc; border-radius: 4px; font-size: 16px; }
        .search-box button { padding: 10px 20px; background-color: #2196F3; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; }
        .search-box button:hover { background-color: #0b7dda; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background-color: #4CAF50; color: white; }
        tr:nth-child(even) { background-color: #f2f2f2; }
        .btn { padding: 6px 12px; margin: 2px; border: none; border-radius: 4px; cursor: pointer; color: white; font-size: 12px; }
        .btn-formato1 { background-color: #2196F3; }
        .btn-formato2 { background-color: #ff9800; }
        .btn-editar { background-color: #4CAF50; }
        .btn-eliminar { background-color: #f44336; }
        .btn:hover { opacity: 0.8; }
        .mensaje { text-align: center; color: #666; margin-top: 20px; }
        @media (max-width: 768px) {
            table, thead, tbody, th, td, tr { display: block; }
            thead tr { display: none; }
            tr { margin-bottom: 15px; border: 1px solid #ddd; }
            td { display: flex; justify-content: space-between; align-items: center; border: none; border-bottom: 1px solid #eee; }
            td:before { content: attr(data-label); font-weight: bold; width: 40%; }
        }
    </style>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>
<body>
<div class="container">
    <h2>Buscar Partidas de Confirmacion</h2>
    <form method="POST" action="index.php?action=confirmacion_buscar" class="search-box">
        <input type="text" name="termino" placeholder="Ingrese nombre o apellido del bautizado" value="<?= htmlspecialchars($termino) ?>" required autofocus>
        <button type="submit">Buscar</button>
    </form>

    <?php if ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>
        <?php if (empty($resultados)): ?>
            <div class="mensaje">No se encontraron registros para "<?= htmlspecialchars($termino) ?>"</div>
        <?php else: ?>
            <div style="overflow-x: auto;">
                <table>
                    <thead>
                        <tr>
                            <th>Fecha</th>
                            <th>Nombres</th>
                            <th>Apellidos</th>
                            <th>Padre</th>
                            <th>Madre</th>
                            <th>Configuración</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($resultados as $b): ?>
                            <tr>
                                <td data-label="Fecha"><?= htmlspecialchars($b['confirmacion_fecha'] ?? '') ?></td>
                                <td data-label="Nombres"><?= htmlspecialchars($b['confirmacion_nombres'] ?? '') ?></td>
                                <td data-label="Apellidos"><?= htmlspecialchars($b['confirmacion_apellidos'] ?? '') ?></td>
                                <td data-label="Padre"><?= htmlspecialchars(($b['confirmacion_padre_nombres'] ?? '') . ' ' . ($b['confirmacion_padre_apellidos'] ?? '')) ?></td>
                                <td data-label="Madre"><?= htmlspecialchars(($b['confirmacion_madre_nombres'] ?? '') . ' ' . ($b['confirmacion_madre_apellidos'] ?? '')) ?></td>
                                <td data-label="Configuración">
                                    <button class="btn btn-formato1" data-id="<?= $b['idconfirmacion'] ?>">Formato 1</button>
                                    <button class="btn btn-formato2" data-id="<?= $b['idconfirmacion'] ?>">Formato 2</button>
                                    <button class="btn btn-editar" data-id="<?= $b['idconfirmacion'] ?>">Editar</button>
                                    <?php if ($esAdmin): ?>
                                        <button class="btn btn-eliminar" data-id="<?= $b['idconfirmacion'] ?>">Eliminar</button>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</div>
<script>
$(document).ready(function() {
    $('.btn-formato1').click(function() {
        var id = $(this).data('id');
        window.parent.$('#contentFrame').attr('src', 'index.php?action=confirmacion_formato1&id=' + id);
    });
    $('.btn-formato2').click(function() {
        var id = $(this).data('id');
        window.parent.$('#contentFrame').attr('src', 'index.php?action=confirmacion_formato2&id=' + id);
    });
    $('.btn-editar').click(function() {
        var id = $(this).data('id');
        window.parent.$('#contentFrame').attr('src', 'index.php?action=confirmacion_editar&id=' + id);
    });
    $('.btn-eliminar').click(function() {
        var id = $(this).data('id');
        if (confirm('¿Está seguro de eliminar este bautismo? Esta acción no se puede deshacer.')) {
            $.post('index.php?action=confirmacion_eliminar', { id: id }, function(response) {
                alert(response);
                location.reload(); // Recarga la página de búsqueda actual
            }).fail(function() {
                alert('Error al eliminar');
            });
        }
    });
});
</script>
</body>
</html>
