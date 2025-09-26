<?php
require_once __DIR__ . '/../src/db.php';
$from = $_GET['from'] ?? null;
$to   = $_GET['to'] ?? null;
$params = [];
$where = [];
if ($from) { $where[] = "t.date >= ?"; $params[] = $from; }
if ($to)   { $where[] = "t.date <= ?"; $params[] = $to; }
$whereSql = $where ? "WHERE " . implode(' AND ', $where) : "";

$sql = "SELECT c.name as category, c.type, SUM(t.amount) as total
        FROM transactions t
        JOIN categories c ON c.id = t.category_id
        $whereSql
        GROUP BY c.id
        ORDER BY total DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$data = $stmt->fetchAll();

header('Content-Type: application/json');
echo json_encode($data);
