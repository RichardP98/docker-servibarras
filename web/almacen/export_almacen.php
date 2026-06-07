<?php
// C:\xampp\htdocs\inventario_red\almacen\export_almacen.php
// ¡Sin espacios en blanco antes de <?php!

include '../db.php'; // correcto si el archivo está dentro de /almacen

// Limpia cualquier buffer previo
if (ob_get_level()) {
    ob_end_clean();
}

// Nombre dinámico del archivo
$filename = 'almacen_' . date('Ymd_His') . '.csv';

// Cabeceras HTTP
header('Content-Type: text/csv; charset=UTF-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');

// BOM para Excel (UTF-8)
echo "\xEF\xBB\xBF";

// Abrir flujo de salida
$out = fopen('php://output', 'w');

// Escribir encabezados
fputcsv($out, [
    'id', 'Proceso', 'Descripcion', 'Cod', 'Rotacion',
    'Stock_Antiguo', 'Codigo_SIESA', 'Stock_Semana', 'Faltante'
], ';');

// Consultar datos
$sql = "SELECT id, Proceso, Descripcion, Cod, Rotacion,
               Stock_Antiguo, Codigo_SIESA, Stock_Semana, Faltante
        FROM almacen
        ORDER BY id";
$res = $conn->query($sql);

// Escribir filas
if ($res) {
    while ($row = $res->fetch_assoc()) {
        foreach ($row as $k => $v) {
            if ($v === null) {
                $row[$k] = '';
            }
        }
        fputcsv($out, $row, ';');
    }
}

// Cerrar flujo y terminar
fclose($out);
exit;