<?php
// Include the configuration and database connection
include "../../config.php";

// Function to get a single registration by ID
function getRegistrationById($id) {
    $sql = "SELECT * FROM registration WHERE id = :id";
    $conn = config::getConnexion(); // Get database connection from config

    try {
        $query = $conn->prepare($sql);
        $query->bindParam(':id', $id, PDO::PARAM_INT);
        $query->execute();
        return $query->fetch(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        die('Error: ' . $e->getMessage());
    }
}

// Check if the ID is passed in the URL
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $registration = getRegistrationById($id);
} else {
    header('Location: registrationList.php');
    exit;
}

// Handle form submission to update the registration
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $event_id = $_POST['event_id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];

    $sql = "UPDATE registration SET event_id = :event_id, name = :name, email = :email, phone = :phone WHERE id = :id";
    $conn = config::getConnexion(); // Get database connection from config

    try {
        $query = $conn->prepare($sql);
        $query->bindParam(':id', $id, PDO::PARAM_INT);
        $query->bindParam(':event_id', $event_id);
        $query->bindParam(':name', $name);
        $query->bindParam(':email', $email);
        $query->bindParam(':phone', $phone);
        $query->execute();

        // Redirect to the registration list page after updating
        header('Location: AudienceList.php');
        exit;
    } catch (Exception $e) {
        die('Error: ' . $e->getMessage());
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Registration</title>
    <style>
   /* General Reset */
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

/* Form Container */
.main-section {
    display: flex;
    justify-content: center; /* Centre horizontalement */
    align-items: center; /* Centre verticalement */
    width: 100%; /* Assure qu'il occupe toute la largeur */
    min-height: 100vh; /* Occupe toute la hauteur de la fenêtre */
}

.main-section form {
    background-color: #1e1e1e; /* Fond sombre pour le formulaire */
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.5); /* Ombre douce */
    max-width: 600px; /* Largeur maximale du formulaire */
    width: 100%; /* Prend toute la largeur disponible dans les écrans étroits */
}

/* Form Title */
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

/* Input Fields */
input[type="text"],
input[type="number"],
input[type="email"],
input[type="tel"] {
    width: 100%;
    padding: 12px;
    margin: 10px 0 20px;
    border: 1px solid #ccc;
    border-radius: 5px;
    font-size: 14px;
    background-color: #333; /* Fond gris foncé */
    color: #fff; /* Texte blanc */
}

/* Focused Input Fields */
input[type="text"]:focus,
input[type="number"]:focus,
input[type="email"]:focus,
input[type="tel"]:focus {
    border-color: #5cb85c; /* Bordure verte au focus */
    outline: none;
}

/* Submit Button */
input[type="submit"] {
    background-color: #5cb85c;
    color: white;
    padding: 12px 20px;
    border: none;
    border-radius: 5px;
    font-size: 16px;
    cursor: pointer;
    width: 100%;
    transition: background-color 0.3s;
}

/* Hover State for Submit Button */
input[type="submit"]:hover {
    background-color: #4cae4c; /* Vert plus foncé sur hover */
}

/* Responsive Design */
@media (max-width: 768px) {
    .main-section form {
        width: 90%; /* Réduit la largeur du formulaire sur les petits écrans */
    }

    input[type="submit"] {
        width: 100%;
    }
}

    </style>
</head>
<body>
    
    <form method="POST" action="">
    <h1>Edit Registration</h1>
        <label for="event_id">Event ID:</label>
        <input type="number" name="event_id" value="<?php echo htmlspecialchars($registration['event_id']); ?>" required><br><br>
        
        <label for="name">Full Name:</label>
        <input type="text" name="name" value="<?php echo htmlspecialchars($registration['name']); ?>" required><br><br>
        
        <label for="email">Email:</label>
        <input type="email" name="email" value="<?php echo htmlspecialchars($registration['email']); ?>" required><br><br>
        
        <label for="phone">Phone Number:</label>
        <input type="tel" name="phone" value="<?php echo htmlspecialchars($registration['phone']); ?>" required><br><br>
        
        <input type="submit" value="Update">
    </form>
</body>
</html>
