<?php
require_once __DIR__ . '/../src/db.php';
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Total de gastos por categoría (para gráfico)
$sql = "SELECT c.name AS category, SUM(t.amount) AS total
        FROM transactions t
        JOIN categories c ON t.category_id = c.id
        GROUP BY c.name";
$stmt = $pdo->query($sql);
$chartData = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Gastos Personales</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background: #f8f9fa; }
        h1 { text-align: center; }
        nav { margin: 20px 0; text-align: center; }
        nav a {
            display: inline-block;
            margin: 5px 10px;
            padding: 10px 15px;
            background: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
        nav a:hover { background: #0056b3; }
        section { margin-top: 30px; }
        .chart-container { width: 600px; margin: auto; }
    </style>
</head>
<body>
    <h1>📊 Gestión de Gastos Personales</h1>

    <nav>
        <a href="movimientos.php">📑 Movimientos</a>
        <a href="categorias.php">📂 Categorías</a>
        <a href="reportes.php">📕 Generar PDF Mensual</a>
        <a href="exportar_csv.php">📤 Exportar CSV</a>
    </nav>

    <section>
        <h2 style="text-align:center;">Gráfico de Gastos por Categoría</h2>
        <div class="chart-container">
            <canvas id="gastosChart"></canvas>
        </div>
    </section>

    <script>
        const ctx = document.getElementById('gastosChart').getContext('2d');
        const chartData = <?php echo json_encode($chartData); ?>;

        new Chart(ctx, {
            type: 'pie',
            data: {
                labels: chartData.map(item => item.category),
                datasets: [{
                    data: chartData.map(item => item.total),
                    backgroundColor: ['#ff6384','#36a2eb','#ffce56','#4bc0c0','#9966ff','#ff9f40']
                }]
            }
        });
    </script>
</body>
</html>
