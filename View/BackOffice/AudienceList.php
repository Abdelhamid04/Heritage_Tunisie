<?php
// Include the configuration and database connection
include "../../config.php";

// Function to get all registrations
function getRegistrations() {
    // Define the SQL query to get all registrations
    $sql = "SELECT * FROM registration";
    $conn = config::getConnexion(); // Get database connection from config

    try {
        // Prepare and execute the query
        $query = $conn->prepare($sql);
        $query->execute();
        
        // Fetch all results as an associative array
        return $query->fetchAll(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        die('Error: ' . $e->getMessage());
    }
    
}

// Fetch all registrations
$registrations = getRegistrations();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration List</title>
    <style>
  /* Style général pour le corps de la page */
/* Global Reset */
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
  font-family: Arial, sans-serif;
}

body {
  display: flex;
  min-height: 100vh;
  background-color: #000; /* Black background */
  color: #fff; /* White text for readability */
}


/* Main Content */
.main-content {
  flex: 1;
  padding: 20px;
  display: flex;
  flex-direction: column;
  justify-content: space-between;
  background-color: #000; /* Match main content background with body */
}

.main-header {
  margin-bottom: 20px;
}

.main-header h1 {
  font-size: 24px;
  color: #16a085; /* Green for header text */
}

.main-section {
  flex: 1;
  background-color: #121212; /* Dark black for the content box */
  padding: 20px;
  border-radius: 8px;
  box-shadow: 0 2px 4px rgba(0, 0, 0, 0.5); /* Subtle shadow for the content */
}

.main-section h2 {
  margin-bottom: 10px;
  color: #16a085; /* Green for section headings */
}

/* Footer */
.footer {
  text-align: center;
  padding: 10px;
  background-color: #121212; /* Footer matches sidebar and content */
  color: #fff;
  border-radius: 8px;
}


/* Table */
table {
    width: 100%;
    border-collapse: collapse;
    margin: 20px 0;
    background-color: #1e1e1e; /* Couleur de fond sombre */
    color: #ccc; /* Texte clair */
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.5); /* Ombre douce */
    border-radius: 8px;
    overflow: hidden;
}

/* En-têtes du tableau */
thead {
    background-color: #16a085; /* Vert pour les en-têtes */
    color: white;
    text-align: left;
    font-weight: bold;
    
}

th, td {
    padding: 12px 15px;
    text-align: left;
    font-size: 16px;
    border-bottom: 1px solid #444; /* Bordures sombres */
}

/* Rangées du tableau */
tbody tr:nth-child(even) {
    background-color: #2c2c2c; /* Bande alternée */
}

tbody tr:hover {
    background-color: #333; /* Surlignage au survol */
}

/* Liens pour actions */
a {
    text-decoration: none;
    color: #007bff; /* Bleu pour les liens */
    font-weight: bold;
    padding: 5px 10px;
    border-radius: 5px;
    transition: background-color 0.3s ease;
}

a:hover {
    background-color: #0056b3; /* Bleu plus sombre au survol */
    color: white;
}

/* Boutons pour édition et suppression */
a[href*="editRegistration"] {
    background-color: #5cb85c; /* Vert */
    color: white;
}

a[href*="editRegistration"]:hover {
    background-color: #4cae4c; /* Vert plus sombre */
}

a[href*="deleteRegistration"] {
    background-color: #dc3545; /* Rouge */
    color: white;
}

a[href*="deleteRegistration"]:hover {
    background-color: #c82333; /* Rouge plus sombre */
}

/* Message d'état vide */


/* Bouton retour */
.back-button {
    display: block;
    text-align: center;
    margin: 20px auto;
    background-color: #007bff; /* Bleu */
    color: white;
    padding: 10px 20px;
    font-size: 14px;
    border-radius: 5px;
    transition: background-color 0.3s ease;
    width: fit-content;
}

.back-button:hover {
    background-color: #0056b3; /* Bleu plus sombre */
    color: #fff;
}

/* Responsivité */
@media (max-width: 768px) {
    th, td {
        font-size: 14px;
        padding: 8px 10px;
    }
    
    
}
.generate-pdf-btn {
    display: inline-block;
    padding: 10px 20px;
    background-color: #16a085; /* Green color */
    color: white;
    font-weight: bold;
    text-decoration: none;
    border-radius: 5px;
    margin-left: auto; /* This will push it to the right */
    transition: background-color 0.3s ease;
    font-size: 16px;
}

.generate-pdf-btn:hover {
    background-color: #1abc9c; /* Slightly darker green on hover */
}

/* Style du bouton d'exportation */
button[type="submit"] {
    background-color: #4CAF50; /* Vert pour un bouton d'exportation */
    color: white;
    border: none;
    padding: 12px 24px;
    font-size: 16px;
    border-radius: 8px;
    cursor: pointer;
    transition: background-color 0.3s ease, transform 0.2s ease;
    display: inline-block;
    text-align: center;
    width: 100%; /* Prendre toute la largeur du formulaire */
}

/* Effet au survol du bouton */
button[type="submit"]:hover {
    background-color: #45a049; /* Vert foncé au survol */
    transform: scale(1.05); /* Agrandissement léger au survol */
}

/* Effet lorsque le bouton est désactivé */
button[type="submit"]:disabled {
    background-color: #cccccc; /* Gris clair pour désactiver */
    cursor: not-allowed; /* Curseur interdit */
}

/* Pour rendre le bouton plus petit sur les petits écrans */
@media (max-width: 768px) {
    button[type="submit"] {
        font-size: 14px; /* Réduction de la taille de police pour les petits écrans */
        padding: 10px 20px; /* Moins de padding pour les petits écrans */
    }
}

    </style>
    <link rel="stylesheet" href="index.css">

</head>
<body>
<?php include 'sidebar.php';?>

  <!-- Main Content -->
  <div class="main-content">
    <div class="main-header">
        <h1>Welcome to Heritage Tunisie</h1>
    </div>
    <div class="main-section">
    <h2>Event Audience List</h2>
    <p>View and manage the list of event attendees.</p>
    <div style="display: flex; justify-content: flex-end; padding: 20px;">
    <a href="generatePdf3.php" class="generate-pdf-btn">📄 Generate PDF</a>
    </div>
    <?php if (count($registrations) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Event ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($registrations as $registration): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($registration['id']); ?></td>
                        <td><?php echo htmlspecialchars($registration['event_id']); ?></td>
                        <td><?php echo htmlspecialchars($registration['name']); ?></td>
                        <td><?php echo htmlspecialchars($registration['email']); ?></td>
                        <td><?php echo htmlspecialchars($registration['phone']); ?></td>
                        <td>
                            <!-- Edit Button -->
                            <a href="editRegistration.php?id=<?php echo $registration['id']; ?>">✏️ Update</a>
                            <!-- Delete Button -->
                            <a href="deleteRegistration.php?id=<?php echo $registration['id']; ?>" onclick="return confirm('Are you sure you want to delete this registration?');">🗑️Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
      
    <?php else: ?>
        <p>No registrations found.</p>
    <?php endif; ?>
<form method="post" action="exportToExcel.php">
    <button type="submit">📥 Export to Excel</button>
</form>
<form method="post" enctype="multipart/form-data" action="importFromExcel.php">
    <input type="file" name="file" accept=".xlsx, .xls">
    <button type="submit">📤 Import from Excel</button>
</form>


</body>
<?php
 $servername="localhost";
 $username="root";
 $password ="";
 $dbname="projet";

// Connexion à la base de données avec mysqli
$conn = new mysqli($servername, $username, $password, $dbname);

// Vérifier la connexion
if ($conn->connect_error) {
    die("Connexion échouée: " . $conn->connect_error);
}

// Exemple de requête SQL pour récupérer les données
$sql = "SELECT * FROM registration";
$result = $conn->query($sql);

// Tableau pour stocker les données
$data = array();
while($row = $result->fetch_assoc()) {
    $data[] = $row;
}

// Récupérer le nombre d'inscriptions par événement
function getRegistrationsByEvent($conn) {
    $sql = "SELECT event_id, COUNT(*) as count FROM registration GROUP BY event_id";
    
    // Exécuter la requête
    $result = $conn->query($sql);
    
    // Vérifier s'il y a des résultats
    if ($result->num_rows > 0) {
        // Retourner les résultats sous forme de tableau associatif
        return $result->fetch_all(MYSQLI_ASSOC);
    } else {
        return []; // Retourner un tableau vide si aucun résultat
    }
}

// Récupérer les données groupées par événement
$registrationsByEvent = getRegistrationsByEvent($conn);

// Préparer les labels et les données pour Chart.js
$eventLabels = [];
$registrationCounts = [];

foreach ($registrationsByEvent as $registration) {
    $eventLabels[] = 'Event ' . $registration['event_id']; // Par exemple, "Event 1"
    $registrationCounts[] = $registration['count']; // Nombre d'inscriptions pour cet événement
}

// Fermer la connexion
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Registration Chart</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            text-align: center;
        }
        canvas {
            margin: 20px auto;
        }
    </style>
</head>
<body>
    <h2>Event Registration Statistics</h2>

    <!-- Canvas pour afficher le graphique circulaire -->
    <canvas id="registrationPieChart" width="400" height="400"></canvas>

    <script>
        // Les données récupérées de PHP
        var labels = <?php echo json_encode($eventLabels); ?>;
        var data = <?php echo json_encode($registrationCounts); ?>;

        // Créer le graphique circulaire avec Chart.js
        var ctx = document.getElementById('registrationPieChart').getContext('2d');
        var registrationPieChart = new Chart(ctx, {
            type: 'pie', // Type de graphique circulaire
            data: {
                labels: labels, // Labels des événements
                datasets: [{
                    label: 'Number of Registrations',
                    data: data, // Nombre d'inscriptions pour chaque événement
                    backgroundColor: [
                        'rgba(255, 99, 132, 0.6)',
                        'rgba(54, 162, 235, 0.6)',
                        'rgba(255, 206, 86, 0.6)',
                        'rgba(75, 192, 192, 0.6)',
                        'rgba(153, 102, 255, 0.6)',
                        'rgba(255, 159, 64, 0.6)'
                    ],
                    borderColor: [
                        'rgba(255, 99, 132, 1)',
                        'rgba(54, 162, 235, 1)',
                        'rgba(255, 206, 86, 1)',
                        'rgba(75, 192, 192, 1)',
                        'rgba(153, 102, 255, 1)',
                        'rgba(255, 159, 64, 1)'
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'top', // Position de la légende
                    },
                    title: {
                        display: true,
                        text: 'Number of Registrations by Event' // Titre du graphique
                    }
                }
            }
        });
    </script>
</body>
</html>
</html>
