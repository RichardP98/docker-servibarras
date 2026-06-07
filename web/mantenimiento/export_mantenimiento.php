<?php

include __DIR__ . '/../db.php';

// Limpia cualquier buffer previo (más agresivo)
while (ob_get_level()) {
    ob_end_clean();
}

// Nombre dinámico del archivo
$filename = 'historial_mantenimiento_' . date('Ymd_His') . '.csv';

// Cabeceras HTTP PRIMERO
header('Content-Type: text/csv; charset=UTF-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('Expires: 0');

// BOM para Excel (UTF-8)
echo "\xEF\xBB\xBF";

// Abrir flujo de salida
$out = fopen('php://output', 'w');

// Escribir encabezados
fputcsv($out, [
    'id', 'Equipo', 'Grupo', 'Realizado', 'Técnico', 'Anotacion'
], ';');

// Consultar datos
$sql = "
    SELECT h.id, m.nombre AS Equipo, m.grupo AS Grupo, 
           h.realizado, h.tecnico, h.anotacion
    FROM mantenimientos_historial h
    JOIN mantenimientos m ON h.mantenimiento_id = m.id
    ORDER BY h.id DESC
    LIMIT 27
";
$res = $conn->query($sql);

// Escribir filas
if ($res && $res->num_rows > 0) {
    while ($row = $res->fetch_assoc()) {
        // Convertir nulls y booleans
        foreach ($row as $k => $v) {
            if ($v === null) {
                $row[$k] = '';
            } elseif ($v === 1 || $v === true) {
                $row[$k] = 'Sí';
            } elseif ($v === 0 || $v === false) {
                $row[$k] = 'No';
            }
        }
        fputcsv($out, $row, ';');
    }
}

// Cerrar flujo
fclose($out);
exit;
