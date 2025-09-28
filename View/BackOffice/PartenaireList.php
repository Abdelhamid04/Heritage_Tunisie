<?php
// Include the configuration and database connection
include "../../config.php";

// Function to get all partners
function getPartners() {
    // Define the SQL query to get all partners
    $sql = "SELECT * FROM partenaire";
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

// Fetch all partners
$partners = getPartners();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Partner List</title>
    <style>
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

/* Table Styling */
table {
    width: 100%;
    margin-top: 20px;
    border-collapse: collapse;
    background-color: #1e1e1e; /* Dark background for the table */
    color: #ccc; /* Light text color */
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.5); /* Soft shadow */
    border-radius: 8px;
    overflow: hidden;
}

/* Table Header */
th {
    background-color: #16a085; /* Green background for headers */
    padding: 10px;
    text-align: center;
    font-size: 16px;
    font-weight: bold;
    color: white;
}

/* Table Data */
td {
    padding: 12px;
    text-align: center;
    border-bottom: 1px solid #444; /* Dark borders */
}

/* Table Row Hover */
tr:hover {
    background-color: #333; /* Dark hover background */
}

/* Table Zebra Striping */
tbody tr:nth-child(even) {
    background-color: #2c2c2c; /* Alternating row background */
}

/* Button Styling */
a {
    text-decoration: none;
    color: white;
    padding: 8px 12px;
    font-size: 14px;
    border-radius: 5px;
    display: inline-block;
    transition: background-color 0.3s ease;
    font-weight: bold;
}

/* Edit Button */
a[href*="updatePartenaire"] {
    background-color: #5cb85c; /* Green */
}

a[href*="updatePartenaire"]:hover {
    background-color: #4cae4c; /* Darker green */
}

/* Delete Button */
a[href*="deletePartenaire"] {
    background-color: #dc3545; /* Red */
}

a[href*="deletePartenaire"]:hover {
    background-color: #c82333; /* Darker red */
}

/* Back Button */
.back-button {
    display: block;
    text-align: center;
    margin: 20px auto;
    background-color: #007bff; /* Blue */
    color: white;
    padding: 10px 20px;
    font-size: 14px;
    border-radius: 5px;
    transition: background-color 0.3s ease;
    width: fit-content;
}

.back-button:hover {
    background-color: #0056b3; /* Darker blue */
}


@media (max-width: 768px) {
    th, td {
        font-size: 14px;
        padding: 8px 10px;
    }
    
    
}
.generate-pdf-btn {
    background-color: #28a745; /* Green background for the PDF button */
    color: white;
    padding: 10px 20px;
    font-size: 14px;
    border-radius: 5px;
    cursor: pointer;
    transition: background-color 0.3s ease;
}

.generate-pdf-btn:hover {
    background-color: #218838; /* Darker green on hover */
}

.add-event-btn {
    background-color: #007bff; /* Blue background for both Add and Back buttons */
    color: white;
    padding: 10px 20px;
    font-size: 14px;
    border-radius: 5px;
    cursor: pointer;
    transition: background-color 0.3s ease;
}

.add-event-btn:hover {
    background-color: #0056b3; /* Darker blue on hover */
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
    <h2>Partner List</h2>
    <p>View and manage the list of partners.</p>
    <a href="generatePdf2.php" class="generate-pdf-btn">📄 Generate PDF</a>
        <a href="AddPartenaire.php" class="add-event-btn">➕Add Partenaire</a>
    <?php if (count($partners) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Description</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($partners as $partner): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($partner['id']); ?></td>
                        <td><?php echo htmlspecialchars($partner['nom']); ?></td>
                        <td><?php echo htmlspecialchars($partner['email']); ?></td>
                        <td><?php echo htmlspecialchars($partner['description']); ?></td>
                        <td>
                            <!-- Edit Button -->
                            <a href="updatePartenaire.php?id=<?php echo $partner['id']; ?>">✏️ Update</a>
                            <!-- Delete Button -->
                            <a href="deletePartenaire.php?id=<?php echo $partner['id']; ?>" onclick="return confirm('Are you sure you want to delete this partner?');">🗑️Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
      
    <?php else: ?>
        <p>No partners found.</p>
    <?php endif; ?>
    </div>
    <footer class="footer">
      © 2024 Heritage Tunisie. Preserving Tunisia's Legacy.
    </footer>
  </div>
  
</body>
</html>
