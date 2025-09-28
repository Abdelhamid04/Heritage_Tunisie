<?php
require_once __DIR__ . '/../../vendor/autoload.php';
include "../../config.php";

use PhpOffice\PhpSpreadsheet\IOFactory;

function importFromExcel() {
    if (isset($_FILES['file']['tmp_name'])) {
        $file = $_FILES['file']['tmp_name'];

        try {
            // Charger le fichier Excel
            $spreadsheet = IOFactory::load($file);
            $sheet = $spreadsheet->getActiveSheet();
            $rows = $sheet->toArray();

            // Ignorer la première ligne (en-têtes)
            unset($rows[0]);

            // Connexion à la base de données
            $conn = config::getConnexion();

            foreach ($rows as $row) {
                // Vérifier si les données nécessaires sont présentes
                if (isset($row[1], $row[2], $row[3], $row[4])) {
                    $event_id = $row[1];
                    $name = $row[2];
                    $email = $row[3];
                    $phone = $row[4];

                    // Préparer la requête d'insertion sans l'ID (qui est auto-incrémenté)
                    $sql = "INSERT INTO registration (event_id, name, email, phone) VALUES (?, ?, ?, ?)";
                    $query = $conn->prepare($sql);
                    $query->execute([$event_id, $name, $email, $phone]);
                } else {
                    // Si certaines données sont manquantes, on les ignore ou on log l'erreur
                    echo "Missing data in row: " . implode(', ', $row) . "<br>";
                }
            }

            echo "Import successful!";
        } catch (Exception $e) {
            die('Error: ' . $e->getMessage());
        }
    } else {
        echo "No file uploaded.";
    }
}

importFromExcel();
?>
