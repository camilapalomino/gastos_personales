<?php
require_once __DIR__ . '/../src/db.php';
require_once __DIR__ . '/../vendor/autoload.php';

if (isset($_GET['mes'])) {
    $mes = $_GET['mes'];

    $stmt = $pdo->prepare("SELECT t.date, t.description, t.amount, c.name AS category
                           FROM transactions t
                           JOIN categories c ON t.category_id = c.id
                           WHERE DATE_FORMAT(t.date, '%Y-%m') = :mes
                           ORDER BY t.date");
    $stmt->execute(['mes' => $mes]);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $pdf = new FPDF();
    $pdf->AddPage();
    $pdf->SetFont('Arial','B',16);
    $pdf->Cell(0,10,"Reporte de Gastos - $mes",0,1,'C');

    $pdf->SetFont('Arial','B',12);
    $pdf->Cell(40,10,'Fecha',1);
    $pdf->Cell(60,10,'Categoría',1);
    $pdf->Cell(60,10,'Descripción',1);
    $pdf->Cell(30,10,'Monto',1);
    $pdf->Ln();

    $pdf->SetFont('Arial','',10);
    foreach ($rows as $row) {
        $pdf->Cell(40,10,$row['date'],1);
        $pdf->Cell(60,10,$row['category'],1);
        $pdf->Cell(60,10,utf8_decode($row['description']),1);
        $pdf->Cell(30,10,'$'.number_format($row['amount'],2),1);
        $pdf->Ln();
    }

    $pdf->Output();
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Generar Reporte PDF</title>
</head>
<body>
    <h1>📕 Reporte PDF Mensual</h1>
    <form method="GET">
        <label>Mes (YYYY-MM): </label>
        <input type="month" name="mes" required>
        <button type="submit">Generar PDF</button>
    </form>
    <p><a href="index.php">⬅ Volver al inicio</a></p>
</body>
</html>
