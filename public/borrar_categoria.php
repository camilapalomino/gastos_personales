<?php
require_once __DIR__ . '/../src/db.php';

$id = $_GET['id'] ?? null;
if ($id) {

    $stmt = $pdo->prepare("SELECT COUNT(*) FROM transactions WHERE category_id=?");
    $stmt->execute([$id]);
    if ($stmt->fetchColumn() > 0) {
        die("No se puede eliminar: hay movimientos asociados a esta categoría.");
    }

    $stmt = $pdo->prepare("DELETE FROM categories WHERE id=?");
    $stmt->execute([$id]);
}
header("Location: categorias.php");
exit;
