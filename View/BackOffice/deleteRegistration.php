<?php
// Include the configuration and database connection
include "../../config.php";

if (isset($_GET['id'])) {
    $id = $_GET['id']; // Get the registration ID from the URL

    // Prepare the SQL query to delete the registration
    $sql = "DELETE FROM registration WHERE id = :id";
    $conn = config::getConnexion(); // Get database connection from config

    try {
        $query = $conn->prepare($sql);
        $query->bindParam(':id', $id, PDO::PARAM_INT);
        $query->execute();

        // Redirect to the registration list page after deletion
        header('Location: AudienceList.php');
    } catch (Exception $e) {
        die('Error: ' . $e->getMessage());
    }
} else {
    echo "Invalid request.";
}
?>
