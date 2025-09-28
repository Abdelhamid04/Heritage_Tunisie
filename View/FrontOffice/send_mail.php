<?php
include "../../Controller/RegistrationController.php";
include_once '../../Model/Registration.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use Endroid\QrCode\Builder\Builder; // Pour générer le QR Code

require '../../PHPMailer/src/Exception.php';
require '../../PHPMailer/src/PHPMailer.php';
require '../../PHPMailer/src/SMTP.php';
require '../../vendor/autoload.php'; // Chargez la bibliothèque QR Code

$error = "";
$registration = null;

$registrationController = new RegistrationController();

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["event_id"], $_POST["name"], $_POST["email"], $_POST["phone"])) {
    if (!empty($_POST["event_id"]) && !empty($_POST["name"]) && !empty($_POST["email"]) && !empty($_POST["phone"])) {
        // Ajouter l'inscription à la base de données
        $registration = new Registration(
            null,
            $_POST['event_id'],
            $_POST['name'],
            $_POST['email'],
            $_POST['phone']
        );
        $registrationController->addRegistration($registration);

        // Générer le QR Code
        $qrCodePath = '../temp/';
        if (!file_exists($qrCodePath)) {
            mkdir($qrCodePath, 0777, true); // Créer le dossier s'il n'existe pas
        }

        $qrCodeFile = $qrCodePath . 'qrcode_' . uniqid() . '.png';

        $result = Builder::create()
            ->data("Event ID: {$_POST['event_id']}\nName: {$_POST['name']}\nEmail: {$_POST['email']}\nPhone: {$_POST['phone']}")
            ->encoding(new \Endroid\QrCode\Encoding\Encoding('UTF-8'))
            ->size(300)
            ->margin(10)
            ->build();

        file_put_contents($qrCodeFile, $result->getString());

        // Envoi de l'e-mail
        $mail = new PHPMailer(true);
        try {
            // Configuration SMTP
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'abdlahmid.ellab@gmail.com'; // Votre adresse e-mail
            $mail->Password = 'cipc apnv ybgx csua';       // Votre mot de passe ou clé d'application
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = 587;

            // Destinataires
            $mail->setFrom('abdlahmid.ellab@gmail.com', 'Event Registration');
            $mail->addAddress($_POST['email'], $_POST['name']); // E-mail de l'utilisateur
            $mail->addAddress('abdlahmid.ellab@gmail.com', 'Admin');

            // Ajouter le QR Code comme image inline
            $mail->AddEmbeddedImage($qrCodeFile, 'qr_code_image');

            // Contenu
            $mail->isHTML(true);
            $mail->Subject = "Event Registration Confirmation";
            $mail->Body    = "
                <h1>Bonjour {$_POST['name']},</h1>
                <h2>Registration Confirmation</h2>
                <p>Merci de vous être inscrit à l'événement <b>{$_POST['event_id']}</b>.</p>
                <p>Nous sommes ravis de vous compter parmi les participants.</p>
                <p>Voici votre QR Code d'inscription :</p>
                <p><img src='cid:qr_code_image' alt='QR Code' style='width:200px; height:200px;' /></p>
                <p>Si vous avez des questions, n'hésitez pas à nous contacter.</p>
            ";

            $mail->AltBody = "Bonjour {$_POST['name']},\n\nMerci de vous être inscrit à l'événement {$_POST['event_id']}.\n\nVoici votre QR Code d'inscription.";

            $mail->send();

        } catch (Exception $e) {
            $error = "Erreur lors de l'envoi de l'e-mail : {$mail->ErrorInfo}";
        }

        // Supprimer le fichier QR Code après l'envoi
        unlink($qrCodeFile);

        // Redirection après succès
        header('Location: index.php');
        exit;
    } else {
        $error = "All fields are required.";
    }
}
?>
