<?php
require_once __DIR__ . '/../src/db.php';
require_once __DIR__ . '/../vendor/fpdf.php'; // ajustar ruta

$month = $_GET['month'] ?? date('Y-m'); // formato YYYY-MM
// validar y obtener primer/ultimo día
list($y,$m) = explode('-', $month);
$from = "$y-$m-01";
$to = date("Y-m-t", strtotime($from));

// obtener resumen por categoria
$stmt = $pdo->prepare("SELECT c.name, c.type, SUM(t.amount) as total
                       FROM transactions t
                       JOIN categories c ON c.id = t.category_id
                       WHERE t.date BETWEEN ? AND ?
                       GROUP BY c.id ORDER BY total DESC");
$stmt->execute([$from,$to]);
$data = $stmt->fetchAll();

// totales
$totalGastos = 0; $totalIngresos = 0;
foreach($data as $d){
  if($d['type'] === 'gasto') $totalGastos += $d['total'];
  else $totalIngresos += $d['total'];
}

// Generar PDF
$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial','B',16);
$pdf->Cell(0,10,"Cierre mensual: $month",0,1,'C');
$pdf->Ln(4);
$pdf->SetFont('Arial','B',12);
$pdf->Cell(100,8,'Categoria',1);
$pdf->Cell(40,8,'Tipo',1);
$pdf->Cell(40,8,'Total',1,1,'R');
$pdf->SetFont('Arial','',11);
foreach($data as $d){
  $pdf->Cell(100,8,utf8_decode($d['name']),1);
  $pdf->Cell(40,8,$d['type'],1);
  $pdf->Cell(40,8,number_format($d['total'],2,',','.'),1,1,'R');
}
$pdf->Ln(6);
$pdf->SetFont('Arial','B',12);
$pdf->Cell(100,8,'Total Ingresos',0);
$pdf->Cell(40,8,'',0);
$pdf->Cell(40,8,number_format($totalIngresos,2,',','.'),0,1,'R');
$pdf->Cell(100,8,'Total Gastos',0);
$pdf->Cell(40,8,'',0);
$pdf->Cell(40,8,number_format($totalGastos,2,',','.'),0,1,'R');

$pdf->Output('I', "cierre_{$month}.pdf");
exit;
