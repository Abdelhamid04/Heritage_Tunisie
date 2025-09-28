<?php
require('../../fpdf/fpdf.php'); // Include the FPDF library
include "../../config.php";

// Function to get all registrations
function getRegistrations() {
    $sql = "SELECT * FROM registration";
    $conn = config::getConnexion(); // Get database connection from config

    try {
        $query = $conn->prepare($sql);
        $query->execute();
        return $query->fetchAll(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        die('Error: ' . $e->getMessage());
    }
}

// Fetch all registrations
$registrations = getRegistrations();

$pdf = new FPDF('P', 'mm', 'A3'); // Adjust size as needed (A4 recommended)
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', 12);

// Title of the PDF
$pdf->Cell(200, 10, 'Registration List', 0, 1, 'C');

// Table headers
$pdf->Cell(20, 10, 'ID', 1, 0, 'C');
$pdf->Cell(30, 10, 'Event ID', 1, 0, 'C');
$pdf->Cell(50, 10, 'Name', 1, 0, 'C');
$pdf->Cell(70, 10, 'Email', 1, 0, 'C');
$pdf->Cell(40, 10, 'Phone', 1, 1, 'C');

// Table rows
foreach ($registrations as $registration) {
    $pdf->Cell(20, 10, $registration['id'], 1, 0, 'C');
    $pdf->Cell(30, 10, $registration['event_id'], 1, 0, 'C');
    $pdf->Cell(50, 10, $registration['name'], 1, 0, 'C');
    $pdf->Cell(70, 10, $registration['email'], 1, 0, 'C');
    $pdf->Cell(40, 10, $registration['phone'], 1, 1, 'C');
}

// Output the PDF
$pdf->Output();
exit;
?>
