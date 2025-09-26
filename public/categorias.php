<?php
require_once __DIR__ . '/../src/db.php';
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Crear categoría
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['name'])) {
    $name = trim($_POST['name']);
    if ($name !== '') {
        $stmt = $pdo->prepare("INSERT INTO categories (name) VALUES (:name)");
        $stmt->execute(['name' => $name]);
    }
    header("Location: categorias.php");
    exit;
}

// Eliminar categoría
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM categories WHERE id = :id");
    $stmt->execute(['id' => $_GET['delete']]);
    header("Location: categorias.php");
    exit;
}

$categorias = $pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Categorías</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { border-collapse: collapse; width: 50%; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: center; }
        th { background: #f4f4f4; }
    </style>
</head>
<body>
    <h1>📂 Categorías</h1>
    <form method="POST">
        <input type="text" name="name" placeholder="Nueva categoría" required>
        <button type="submit">Agregar</button>
    </form>

    <table>
        <thead>
            <tr><th>ID</th><th>Nombre</th><th>Acciones</th></tr>
        </thead>
        <tbody>
            <?php foreach ($categorias as $cat): ?>
                <tr>
                    <td><?= $cat['id'] ?></td>
                    <td><?= htmlspecialchars($cat['name']) ?></td>
                    <td><a href="?delete=<?= $cat['id'] ?>" onclick="return confirm('¿Eliminar categoría?')">Eliminar</a></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <p><a href="index.php">⬅ Volver al inicio</a></p>
</body>
</html>
