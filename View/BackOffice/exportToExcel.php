<?php
require_once __DIR__ . '/../../vendor/autoload.php';
include "../../config.php";

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

function exportToExcel() {
    $spreadsheet = new Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();

    // Définition des en-têtes
    $sheet->setCellValue('A1', 'ID');
    $sheet->setCellValue('B1', 'Event ID');
    $sheet->setCellValue('C1', 'Name');
    $sheet->setCellValue('D1', 'Email');
    $sheet->setCellValue('E1', 'Phone');

    // Récupération des données
    $sql = "SELECT * FROM registration";
    $conn = config::getConnexion();
    $query = $conn->prepare($sql);
    $query->execute();
    $registrations = $query->fetchAll(PDO::FETCH_ASSOC);

    // Ajout des données dans le fichier Excel
    $rowIndex = 2;
    foreach ($registrations as $registration) {
        $sheet->setCellValue('A' . $rowIndex, $registration['id']);
        $sheet->setCellValue('B' . $rowIndex, $registration['event_id']);
        $sheet->setCellValue('C' . $rowIndex, $registration['name']);
        $sheet->setCellValue('D' . $rowIndex, $registration['email']);
        $sheet->setCellValue('E' . $rowIndex, $registration['phone']);
        $rowIndex++;
    }

    // Exporter le fichier Excel
    $writer = new Xlsx($spreadsheet);
    $fileName = 'registrations.xlsx';
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment;filename="' . $fileName . '"');
    header('Cache-Control: max-age=0');

    $writer->save('php://output');
    exit();
}

exportToExcel();
