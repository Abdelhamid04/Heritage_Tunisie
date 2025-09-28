<?php

include "../../Controller/EventController.php";
$eventC = new EventController();
$list = $eventC->eventList();

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event List</title>
</head>
<style>  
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

/* Sidebar */
.sidebar {
  width: 250px;
  background-color: #121212; /* Dark black for sidebar */
  display: flex;
  flex-direction: column;
  padding: 20px 0;
}

.sidebar h2 {
  text-align: center;
  margin-bottom: 20px;
  font-size: 18px;
  color: #fff; /* White text for the title */
}

.sidebar a {
  color: #fff;
  text-decoration: none;
  padding: 10px 20px;
  border-radius: 5px;
  margin: 5px 10px;
  display: block;
  transition: background-color 0.3s;
}

.sidebar a:hover {
  background-color: #333; /* Slightly lighter black for hover */
}

.sidebar a.active {
  background-color: #16a085; /* Green for the active link */
  color: #fff; /* White text for contrast */
}

/* Dropdown Menu */
.dropdown-menu {
  display: none;
  background-color: #1a1a1a;
  padding: 10px 0;
  margin-left: 20px;
}

.dropdown-menu a {
  margin-left: 20px;
  padding: 10px;
}

.dropdown.open .dropdown-menu {
  display: block;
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

/* Button Styling */
button, .update-button, .delete-button, .add-event-btn, .back-button {
    padding: 10px 15px;
    font-size: 14px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    transition: background-color 0.3s ease;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
}

/* Update Button */
.update-button {
    background-color: #5cb85c; /* Green background for update */
    color: white;
}

.update-button:hover {
    background-color: #4cae4c; /* Darker green on hover */
}

/* Delete Button */
.delete-button {
    background-color: #dc3545; /* Red background for delete */
    color: white;
}

.delete-button:hover {
    background-color: #c82333; /* Darker red on hover */
}

/* Add Event Button and Back Button (same style) */
.add-event-btn,
.back-button {
    background-color: #007bff; /* Blue background for both Add and Back buttons */
    color: white;
    padding: 10px 20px;
    font-size: 14px;
    border-radius: 5px;
    cursor: pointer;
    transition: background-color 0.3s ease;
}

.add-event-btn:hover,
.back-button:hover {
    background-color: #0056b3; /* Darker blue on hover */
}

/* Button Container for organizing buttons */
.button-container {
    display: flex;
    justify-content: space-between; /* Space buttons evenly */
    gap: 10px; /* Add space between buttons */
    margin-top: 20px;
}

/* Centering Buttons for Mobile */
@media (max-width: 768px) {
    .button-container {
        flex-direction: column; /* Stack buttons on small screens */
        align-items: center; /* Center buttons */
    }

    .update-button, .delete-button, .add-event-btn, .back-button {
        width: 100%; /* Make buttons full width on small screens */
    }
}

/* Message for No Events */
.no-events {
    color: #ccc;
    font-style: italic;
    text-align: center;
    font-size: 18px;
    margin-top: 20px;
}

.qr-code-button {
    background-color: #ffc107; /* Yellow for QR Code button */
    color: #333;
    padding: 10px 15px;
    text-decoration: none;
    border-radius: 5px;
    font-weight: bold;
    transition: background-color 0.3s ease;
}

.qr-code-button:hover {
    background-color: #e0a800; /* Darker yellow on hover */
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
</style>
<link rel="stylesheet" href="index.css">

<body>
    
<?php include 'sidebar.php';?>

    <!-- Main Content -->
  <div class="main-content">
    <div class="main-header">
        <h1>Welcome to Heritage Tunisie</h1>
    </div>
    <div class="main-section">
        <h2>Event List</h2>
        <p>View and manage the list of events.</p>
        <a href="generatePdf1.php" class="generate-pdf-btn">📄 Generate PDF</a>
        <a href="addEvent.php" class="add-event-btn">➕Add Event</a>
    <table border>
    <tr>
        <th>ID</th>
        <th>Event Title</th>
        <th>Date</th>
        <th>Location</th>
        <th>Price</th>
        <th>Partenaire</th> <!-- Afficher le nom du partenaire ici -->
        <th>Action</th>
    </tr>

    <?php
    if (empty($list)) {
        echo "<tr><td colspan='7' class='no-events'>No events available.</td></tr>";
    } else {
        foreach ($list as $event) {
    ?> 
    <tr>
        <td><?= $event['id']; ?></td>
        <td><?= $event['title']; ?></td>
        <td><?= $event['date']; ?></td>
        <td><?= $event['location']; ?></td>
        <td><?= $event['price']; ?></td>
        <td><?= $event['partenaire_name']; ?></td> <!-- Afficher le nom du partenaire -->
        <td>
            <!-- Register button that redirects to the registration page -->
           <!-- Update button to call updateEvent.php with the event ID -->
           <form method="POST" action="updateEvent.php">
                    <input type="submit" name="update" value="✏️ Update"class="update-button">
                    <input type="hidden" value=<?= $event['id']; ?> name="id">
                </form>
                <!-- Delete link to call deleteEvent.php with the event ID -->
                <a href="deleteEvent.php?id=<?= $event['id']; ?>"class="delete-button">🗑️Delete</a>

                <!-- QR Code Button -->
                <a href="generateQrCode.php?id=<?= $event['id']; ?>&title=<?= urlencode($event['title']); ?>" target="_blank" class="qr-code-button">📷 QR Code</a>
        </td>
    </tr>
    <?php
        }
    }
    ?>
</table>
</div>
    <footer class="footer">
      © 2024 Heritage Tunisie. Preserving Tunisia's Legacy.
    </footer>
  </div>
</body>

</html>
