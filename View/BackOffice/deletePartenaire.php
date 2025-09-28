<?php
// Include the configuration and database connection
include "../../config.php";

if (isset($_GET['id'])) {
    $id = $_GET['id']; // Get the partner ID from the URL

    // Prepare the SQL query to delete the partner
    $sql = "DELETE FROM partenaire WHERE id = :id";
    $conn = config::getConnexion(); // Get database connection from config

    try {
        $query = $conn->prepare($sql);
        $query->bindParam(':id', $id, PDO::PARAM_INT); // Bind the ID parameter
        $query->execute();

        // Redirect to the partner list page after deletion
        header('Location: PartenaireList.php');
    } catch (Exception $e) {
        die('Error: ' . $e->getMessage());
    }
} else {
    echo "Invalid request.";
}
?>
