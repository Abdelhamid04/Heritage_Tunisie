<?php
require_once __DIR__ . '/../../vendor/autoload.php';

use Endroid\QrCode\Builder\Builder;

if (isset($_GET['id'])) {
    $eventId = $_GET['id'];
    $eventTitle = $_GET['title'];

    // Define the QR code content (customize this as needed)
    $qrContent = "Event ID: $eventId\nTitle: $eventTitle";

    // Generate the QR code
    $result = Builder::create()
        ->data($qrContent)
        ->size(300)
        ->margin(10)
        ->build();

    // Output the QR code image
    header('Content-Type: ' . $result->getMimeType());
    echo $result->getString();
    exit;
}
