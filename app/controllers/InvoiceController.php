<?php
require_once '../config/config.php';
require_once '../config/database.php';
require_once '../models/Billing.php';
require_once '../helpers/auth.php';
requireLogin();

require_once '../../fpdf/fpdf.php'; // Ensure FPDF is installed via composer or manually
$model = new Billing($pdo);

$id = $_GET['id'] ?? null;
$bill = $model->findBill($id);

if (!$bill) {
    die("Bill not found");
}

$pdf = new FPDF();
$pdf->AddPage();

// Header
$pdf->SetFont('Arial', 'B', 16);
$pdf->Cell(0, 10, 'Hospital Invoice', 0, 1, 'C');
$pdf->Ln(5);

// Hospital Info (customize these)
$pdf->SetFont('Arial', '', 12);
$pdf->Cell(0, 6, 'CityCare Medical Centre', 0, 1, 'C');
$pdf->Cell(0, 6, 'Plot 24, Medical Avenue, Lagos, Nigeria', 0, 1, 'C');
$pdf->Cell(0, 6, 'Phone: +234 800 000 0000 | Email: info@citycare.com', 0, 1, 'C');
$pdf->Ln(10);

// Patient Info
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(0, 8, 'Patient Information', 0, 1);
$pdf->SetFont('Arial', '', 11);
$pdf->Cell(0, 6, 'Name: ' . $bill['patient_name'], 0, 1);
$pdf->Cell(0, 6, 'Bill ID: ' . $bill['id'], 0, 1);
$pdf->Cell(0, 6, 'Date: ' . date('d M Y', strtotime($bill['created_at'])), 0, 1);
$pdf->Ln(8);

// Bill Items Table
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(120, 8, 'Description', 1);
$pdf->Cell(60, 8, 'Amount (₦)', 1, 1, 'R');

$pdf->SetFont('Arial', '', 11);
foreach ($bill['items'] as $item) {
    $pdf->Cell(120, 8, $item['description'], 1);
    $pdf->Cell(60, 8, number_format($item['amount'], 2), 1, 1, 'R');
}

$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(120, 8, 'Total', 1);
$pdf->Cell(60, 8, '₦' . number_format($bill['total_amount'], 2), 1, 1, 'R');
$pdf->Ln(10);

// Payments
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(0, 8, 'Payments', 0, 1);

$pdf->SetFont('Arial', '', 11);
if (count($bill['payments']) > 0) {
    foreach ($bill['payments'] as $p) {
        $pdf->Cell(80, 8, ucfirst($p['payment_method']), 1);
        $pdf->Cell(40, 8, '₦' . number_format($p['amount_paid'], 2), 1);
        $pdf->Cell(70, 8, date('d M Y, H:i', strtotime($p['payment_date'])), 1, 1);
    }
} else {
    $pdf->Cell(0, 8, 'No payments recorded yet.', 1, 1);
}
$pdf->Ln(8);

// Summary
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(0, 8, 'Status: ' . ucfirst($bill['status']), 0, 1);
$pdf->Ln(5);
$pdf->SetFont('Arial', '', 11);
$pdf->MultiCell(0, 6, "Thank you for choosing CityCare Medical Centre.\nPlease retain this invoice for your records.");

// Output
$pdf->Output('I', 'Invoice_' . $bill['id'] . '.pdf');
exit;
