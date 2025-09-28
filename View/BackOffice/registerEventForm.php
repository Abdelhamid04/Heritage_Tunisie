<?php
include "../Controller/RegistrationController.php";
include_once '../Model/Registration.php';
$error = "";
$registration = null;

$registrationController = new RegistrationController();

// Twilio API credentials
require_once '../vendor/autoload.php'; // Make sure to update the path

use Twilio\Rest\Client;

if (isset($_POST["event_id"], $_POST["name"], $_POST["email"], $_POST["phone"])) {
    if (!empty($_POST["event_id"]) && !empty($_POST["name"]) && !empty($_POST["email"]) && !empty($_POST["phone"])) {
        $registration = new Registration(
            null,
            $_POST['event_id'],
            $_POST['name'],
            $_POST['email'],
            $_POST['phone']
        );
        $registrationController->addRegistration($registration);

        // Redirect after sending the SMS
        header('Location: http://localhost/event/index.html');
        exit;
        
    } else {
        $error = "All fields are required.";
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Event</title>
    <style>
    /* Général - Mise en page */
    * {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

/* Body Styling */
body {
    display: flex;
    justify-content: center; /* Centre horizontalement */
    align-items: center; /* Centre verticalement */
    min-height: 100vh; /* Assure que le corps occupe toute la hauteur de la fenêtre */
    margin: 0;
    background-color: #000; /* Conserve le fond noir */
    color: #fff; /* Texte blanc */
}
/* Form Title */


/* Conteneur principal */
.container {
    width: 50%;
    margin: 50px auto;
    padding: 20px;
    background-color: #fff;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    border-radius: 8px;
}



/* Messages d'erreur */
p {
    color: red;
    font-weight: bold;
}

/* Labels */

h1 {
    text-align: center;
    font-size: 24px;
    color: #16a085; /* Vert pour le titre */
    margin-bottom: 20px;
}

/* Label Styling */
label {
    display: block;
    font-size: 14px;
    color: #ccc; /* Gris clair pour les labels */
    margin-bottom: 5px;
}
/* Champs de saisie */
input[type="text"],
input[type="email"],
input[type="number"] {
    width: 100%;
    padding: 12px;
    margin: 10px 0 20px;
    border: 1px solid #ccc;
    border-radius: 5px;
    font-size: 14px;
    background-color: #333; /* Fond gris foncé */
    color: #fff; /* Texte blanc */
}

input[type="text"]:focus,
input[type="email"]:focus,
input[type="number"]:focus {
    border-color: #5cb85c;
    outline: none;
}

/* Bouton de soumission */
button[type="submit"] {
    background-color: #5cb85c;
    color: white;
    padding: 12px 20px;
    border: none;
    border-radius: 5px;
    font-size: 16px;
    cursor: pointer;
    width: 100%;
    margin-top: 10px;
}

button[type="submit"]:hover {
    background-color: #4cae4c;
}

/* Formulaire - Espacement */
form {
    max-width: 500px;
    margin: 0 auto;
}

/* Réactivité - Formulaire adapté aux petits écrans */
@media (max-width: 768px) {
    .container {
        width: 90%;
    }
}

    </style>
</head>
<body>
    <h1>Register for an Event</h1>
    <?php if (!empty($error)) echo "<p style='color:red;'>$error</p>"; ?>
    <form method="POST" action="send_mail.php" onsubmit="return validateForm()">
        <label for="event_id">Event ID:</label>
        <input type="number" name="event_id" id="event_id" required><br><br>

        <label for="name">Name:</label>
        <input type="text" name="name" id="name" required><br><br>

        <label for="email">Email:</label>
        <input type="email" name="email" id="email" required><br><br>

        <label for="phone">Phone:</label>
        <input type="text" name="phone" id="phone" required><br><br>

        <button type="submit">Submit</button>
    </form>
    
    <script>
        function validateForm() {
            var name = document.getElementById("name").value;
            var email = document.getElementById("email").value;
            var phone = document.getElementById("phone").value;
            
            if (name == "" || email == "" || phone == "") {
                alert("All fields are required.");
                return false;
            }
            
            // Vérification du nom (au moins 2 caractères)
            if (name.length < 2) {
                alert("Name must be at least 2 characters long.");
                return false;
            }
            
            // Vérification de l'email
            var emailPattern = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,6}$/;
            if (!emailPattern.test(email)) {
                alert("Please enter a valid email address.");
                return false;
            }
            
            // Vérification du téléphone (8 chiffres par exemple)
            var phonePattern = /^\d{8}$/;
            if (!phonePattern.test(phone)) {
                alert("Please enter a valid 8-digit phone number.");
                return false;
            }
            
            return true;
        }
    </script>
</body>
</html>