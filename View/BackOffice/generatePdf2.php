<?php
require('../../fpdf/fpdf.php'); // Include the FPDF library
include "../../config.php";

// Function to get all partners
function getPartners() {
    $sql = "SELECT * FROM partenaire";
    $conn = config::getConnexion(); // Get database connection from config

    try {
        $query = $conn->prepare($sql);
        $query->execute();
        return $query->fetchAll(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        die('Error: ' . $e->getMessage());
    }
}

// Fetch all partners
$partners = getPartners();

$pdf = new FPDF('P', 'mm', 'A4'); // Adjust size as needed (A3 for wider space)
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', 10);

// Title of the PDF
$pdf->Cell(200, 10, 'Partner List', 0, 1, 'C');

// Table headers (without description)
$pdf->Cell(20, 10, 'ID', 1, 0, 'C');
$pdf->Cell(80, 10, 'Name', 1, 0, 'C');
$pdf->Cell(80, 10, 'Email', 1, 1, 'C');

// Table rows (without description)
foreach ($partners as $partner) {
    $pdf->Cell(20, 10, $partner['id'], 1, 0, 'C');
    $pdf->Cell(80, 10, $partner['nom'], 1, 0, 'C');
    $pdf->Cell(80, 10, $partner['email'], 1, 1, 'C');
}

// Output the PDF
$pdf->Output();
exit;
?>
