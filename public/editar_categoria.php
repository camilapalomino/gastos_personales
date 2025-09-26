<?php
require_once __DIR__ . '/../src/db.php';

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: categorias.php");
    exit;
}

// Obtener datos actuales
$stmt = $pdo->prepare("SELECT * FROM categories WHERE id = ?");
$stmt->execute([$id]);
$cat = $stmt->fetch();

if (!$cat) {
    die("Categoría no encontrada.");
}

// Guardar cambios
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $type = $_POST['type'];
    if (!empty($name)) {
        $stmt = $pdo->prepare("UPDATE categories SET name=?, type=? WHERE id=?");
        $stmt->execute([$name, $type, $id]);
        header("Location: categorias.php");
        exit;
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Editar Categoría</title>
</head>
<body>
<h2>Editar Categoría</h2>
<form method="post">
  Nombre: <input name="name" value="<?=htmlspecialchars($cat['name'])?>" required>
  Tipo:
  <select name="type">
    <option value="gasto" <?= $cat['type']=='gasto'?'selected':'' ?>>Gasto</option>
    <option value="ingreso" <?= $cat['type']=='ingreso'?'selected':'' ?>>Ingreso</option>
  </select>
  <button>Guardar</button>
</form>
<a href="categorias.php">← Volver</a>
</body>
</html>
