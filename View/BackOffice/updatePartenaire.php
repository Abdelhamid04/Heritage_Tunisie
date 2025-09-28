<?php
// Include the configuration and database connection
include "../../config.php";

// Function to get a single partner by ID
function getPartnerById($id) {
    $sql = "SELECT * FROM partenaire WHERE id = :id";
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
    $partner = getPartnerById($id);
} else {
    header('Location: PartenaireList.php');
    exit;
}

// Handle form submission to update the partner
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $description = $_POST['description'];

    $sql = "UPDATE partenaire SET nom = :name, email = :email, description = :description WHERE id = :id";
    $conn = config::getConnexion(); // Get database connection from config

    try {
        $query = $conn->prepare($sql);
        $query->bindParam(':id', $id, PDO::PARAM_INT);
        $query->bindParam(':name', $name);
        $query->bindParam(':email', $email);
        $query->bindParam(':description', $description);
        $query->execute();

        // Redirect to the partner list page after updating
        header('Location: PartenaireList.php');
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
    <title>Edit Partner</title>
    <style>
  /* Global Reset */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

/* Body Styling */
body {
    display: flex;
    justify-content: center; /* Centrer horizontalement */
    align-items: center; /* Centrer verticalement */
    min-height: 100vh; /* Hauteur minimale sur tout l'écran */
    margin: 0;
    background-color: #121212; /* Fond noir */
    color: #fff; /* Texte blanc */
}

/* Form Container */
.container {
    width: 90%;
    max-width: 500px;
    padding: 20px;
    background-color: #1e1e1e; /* Fond sombre pour contraste */
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.5); /* Ombre douce */
    border-radius: 8px;
}

/* Form Title */
h1 {
    text-align: center;
    color: #16a085; /* Vert pour le titre */
    margin-bottom: 20px;
}

/* Labels */
label {
    display: block;
    font-size: 14px;
    font-weight: bold;
    margin-bottom: 5px;
    color: #ccc; /* Texte gris clair */
}

/* Input and Textarea Fields */
input[type="text"],
input[type="email"],
textarea {
    width: 100%;
    padding: 10px;
    margin: 10px 0 20px;
    border: 1px solid #333;
    border-radius: 5px;
    font-size: 14px;
    background-color: #2a2a2a; /* Fond gris foncé */
    color: #fff; /* Texte blanc */
    transition: border-color 0.3s ease;
}

/* Focus State for Inputs */
input[type="text"]:focus,
input[type="email"]:focus,
textarea:focus {
    border-color: #16a085; /* Vert clair sur focus */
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
    transition: background-color 0.3s ease;
}

/* Hover State for Submit Button */
input[type="submit"]:hover {
    background-color: #4cae4c;
}

/* Responsive Design */
@media (max-width: 768px) {
    .container {
        width: 90%;
    }

    input[type="submit"] {
        width: 100%;
    }
}

    </style>
</head>
<body>
    <div class="container">
        <h1>Edit Partner</h1>
        <form method="POST" action="">
            <label for="name">Name:</label>
            <input type="text" name="name" value="<?php echo htmlspecialchars($partner['nom']); ?>" required>
            
            <label for="email">Email:</label>
            <input type="email" name="email" value="<?php echo htmlspecialchars($partner['email']); ?>" required>
            
            <label for="description">Description:</label>
            <textarea name="description" rows="4" required><?php echo htmlspecialchars($partner['description']); ?></textarea>
            
            <input type="submit" value="Update">
        </form>
    </div>
</body>
</html>
