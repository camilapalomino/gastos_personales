<?php
require_once __DIR__ . '/../src/db.php';

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=movimientos.csv');

$output = fopen('php://output', 'w');
fputcsv($output, ['Fecha', 'Categoría', 'Descripción', 'Monto']);

$sql = "SELECT t.date, c.name AS category, t.description, t.amount
        FROM transactions t
        JOIN categories c ON t.category_id = c.id
        ORDER BY t.date DESC";

$stmt = $pdo->query($sql);
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    fputcsv($output, $row);
}

fclose($output);
exit;
