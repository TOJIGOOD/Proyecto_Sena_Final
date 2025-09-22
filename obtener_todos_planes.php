<?php
// usuarios/obtener_todos_los_planes.php
require_once __DIR__ . '/db.php'; // sube un nivel y carga db.php

header('Content-Type: text/html; charset=utf-8');

$planes_data = ejecutarConsulta("SELECT * FROM planes ORDER BY tipo_mascota ASC, precio_mensual ASC");

if (!$planes_data || $planes_data->num_rows === 0) {
    echo '<p>No hay planes disponibles.</p>';
    exit;
}

while($plan = $planes_data->fetch_assoc()):
    $nombre = htmlspecialchars($plan['nombre_plan']);
    $tipo = htmlspecialchars(ucfirst($plan['tipo_mascota']));
    $descripcion = htmlspecialchars($plan['descripcion']);
    $mensual = number_format($plan['precio_mensual'], 0, ',', '.');
    $anual = number_format($plan['precio_anual'], 0, ',', '.');
?>
<div class="all-plans-item">
    <h4><?= $nombre ?> (<?= $tipo ?>)</h4>
    <p><strong>Descripción:</strong> <?= $descripcion ?></p>
    <p><strong>Mensual:</strong> $<?= $mensual ?></p>
    <p><strong>Anual:</strong> $<?= $anual ?></p>
</div>
<?php
endwhile;

