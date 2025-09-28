<?php
require('../../fpdf/fpdf.php'); // Include the FPDF library

// Fetch the event data from the database or use the same list from your controller
include "../../Controller/EventController.php";
$eventC = new EventController();
$list = $eventC->eventList();

$pdf = new FPDF('P', 'mm', 'A3'); 
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', 12);

// Title of the PDF
$pdf->Cell(200, 10, 'Event List', 0, 1, 'C');

// Table headers

$pdf->Cell(100, 10, 'Event Title', 1, 0, 'C');
$pdf->Cell(25, 10, 'Date', 1, 0, 'C');
$pdf->Cell(50, 10, 'Location', 1, 0, 'C');
$pdf->Cell(10, 10, 'Price', 1, 0, 'C');
$pdf->Cell(100, 10, 'Partenaire', 1, 1, 'C');

// Table rows
foreach ($list as $event) {
    
    $pdf->Cell(100, 10, $event['title'], 1, 0, 'C');
    $pdf->Cell(25, 10, $event['date'], 1, 0, 'C');
    $pdf->Cell(50, 10, $event['location'], 1, 0, 'C');
    $pdf->Cell(10, 10, $event['price'], 1, 0, 'C');
    $pdf->Cell(100, 10, $event['partenaire_name'], 1, 1, 'C');
}

// Output the PDF
$pdf->Output();
exit;
?>
