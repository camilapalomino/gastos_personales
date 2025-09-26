<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
echo "Archivo cargado correctamente<br>";

require_once __DIR__ . '/../src/db.php';
error_reporting(E_ALL);
ini_set('display_errors', 1);

$stmt = $pdo->query("SELECT * FROM transactions");
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "<pre>";
print_r($rows);
echo "</pre>";
?>