<?php
include "../../Model/Event.php";
include "../../Controller/EventController.php";
$event = null;
$error = "";
// create an instance of the controller
$eventController = new EventController();

// Use isset() to check if the keys title, date, location, and price exist before accessing them
if (
    isset($_POST["title"]) && isset($_POST["date"]) && isset($_POST["location"]) && isset($_POST["price"])
) {
    // Use empty() to check if the keys title, date, location, and price have values
    if (
        !empty($_POST["title"]) && !empty($_POST["date"]) && !empty($_POST["location"]) && !empty($_POST["price"])
    ) {
        // Create an object with the new values to update the selected event
        $event = new Event(
            null,
            $_POST['title'],
            $_POST['date'],
            $_POST['location'],
            $_POST['price'],
            $_POST['partenaire'] // Ajout du partenaire
        );
        // Call the updateEvent function
        $eventController->updateEvent($event, $_POST['id']);
        // Once the update is done, redirect to the event list page
        header('Location:eventList.php');
    } else {
        // Message in case of missing information
        $error = "Missing information";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Event</title>
    <style>
       
    /* General Reset */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: Arial, sans-serif;
    }

    body {
  display: flex;
  justify-content: center; /* Centre horizontalement */
  align-items: center; /* Centre verticalement */
  min-height: 100vh; /* Assure que le corps occupe toute la hauteur de la fenêtre */
  margin: 0;
  background-color: #000; /* Conserve le fond noir */
  color: #fff; /* Texte blanc */
}

    /* Sidebar */
    .sidebar {
      width: 250px;
      background-color: #121212;
      /* Dark black for sidebar */
      display: flex;
      flex-direction: column;
      padding: 20px 0;
    }

    .sidebar h2 {
      text-align: center;
      margin-bottom: 20px;
      font-size: 18px;
      color: #fff;
      /* White text for the title */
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
      background-color: #333;
      /* Slightly lighter black for hover */
    }

    .sidebar a.active {
      background-color: #16a085;
      /* Green for the active link */
      color: #fff;
      /* White text for contrast */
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
      background-color: #000;
      /* Match main content background with body */
    }

    .main-header {
      margin-bottom: 20px;
    }

    .main-header h1 {
      font-size: 24px;
      color: #16a085;
      /* Green for header text */
    }
    .main-section {
  display: flex;
  justify-content: center; /* Centre horizontalement */
  align-items: center; /* Centre verticalement */
  width: 100%; /* S'assure qu'il occupe toute la largeur */
}

    .main-section h2 {
      margin-bottom: 10px;
      color: #16a085;
      /* Green for section headings */
    }

    /* Footer */
    .footer {
      text-align: center;
      padding: 10px;
      background-color: #121212;
      /* Footer matches sidebar and content */
      color: #fff;
      border-radius: 8px;
    }

    /* Form Styling */
    .main-section form {
  background-color: #1e1e1e; /* Fond sombre pour le formulaire */
  padding: 20px;
  border-radius: 8px;
  box-shadow: 0 2px 4px rgba(0, 0, 0, 0.5); /* Ombre douce */
  max-width: 600px;
  width: 100%; /* Prend toute la largeur disponible dans les écrans étroits */
  margin: 0 auto;
}

    .main-section h2 {
      color: #16a085; /* Green for section title */
      margin-bottom: 20px;
    }

    label {
      display: block;
      font-size: 14px;
      color: #ccc; /* Light gray color for labels */
      margin-bottom: 5px;
    }

    input[type="text"], 
    input[type="date"], 
    input[type="number"] {
      width: 100%;
      padding: 12px;
      margin: 10px 0 20px;
      border: 1px solid #ccc;
      border-radius: 5px;
      font-size: 14px;
      background-color: #333; /* Dark background for inputs */
      color: #fff; /* White text in inputs */
    }

    input[type="text"]:focus, 
    input[type="date"]:focus, 
    input[type="number"]:focus {
      border-color: #5cb85c; /* Green border on focus */
      outline: none;
    }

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

    input[type="submit"]:hover {
      background-color: #4cae4c; /* Darker green on hover */
    }

    /* Responsive */
    @media (max-width: 768px) {
      .main-section form {
        width: 90%;
      }

      input[type="submit"] {
        width: 100%;
      }
    }
     
  </style>
</head>

<body>
    <?php
    // $_POST['id'] retrieved from the form related to the update button on the event list page
    if (isset($_POST['id'])) {
        // Retrieve the event to be updated by its ID
        $event = $eventController->getEventById($_POST['id']);
    ?>
        <!-- Populate the form with the data of the event to be updated -->
        <form id="event" action="" method="POST">
    <label for="id">Event ID:</label>
    <input class="form-control form-control-user" type="text" id="id" name="id" readonly value="<?php echo $_POST['id'] ?>"><br>

    <label for="title">Event Title:</label>
    <input class="form-control form-control-user" type="text" id="title" name="title" value="<?php echo $event['title'] ?>"><br>

    <label for="date">Event Date:</label>
    <input class="form-control form-control-user" type="date" id="date" name="date" value="<?php echo $event['date'] ?>"><br>

    <label for="location">Event Location:</label>
    <input class="form-control form-control-user" type="text" id="location" name="location" value="<?php echo $event['location'] ?>"><br>

    <label for="price">Event Price:</label>
    <input class="form-control form-control-user" type="text" id="price" name="price" value="<?php echo $event['price'] ?>"><br>

    <label for="partenaire">Partenaire:</label>
    <input class="form-control form-control-user" type="text" id="partenaire" name="partenaire" value="<?php echo $event['partenaire']; ?>"><br>

    <input type="submit" value="Save">
</form>

        <script>
document.getElementById('event').addEventListener('submit', function(event) {
    var title = document.getElementById('title').value.trim();
    var date = document.getElementById('date').value.trim();
    var location = document.getElementById('location').value.trim();
    var price = document.getElementById('price').value.trim();
    var partenaire = document.getElementById('partenaire').value.trim();
    var errorMessage = '';

    if (title === '') {
        errorMessage += 'Le titre de l\'événement est requis.\n';
    }

    if (date === '') {
        errorMessage += 'La date de l\'événement est requise.\n';
    }

    if (location === '') {
        errorMessage += 'Le lieu de l\'événement est requis.\n';
    }

    if (price === '') {
        errorMessage += 'Le prix de l\'événement est requis.\n';
    }

    if (partenaire === '') {
        errorMessage += 'Le partenaire de l\'événement est requis.\n';
    }

    if (errorMessage) {
        alert(errorMessage);
        event.preventDefault();
    }
});

</script>

    <?php
    }
    ?>
</body>

</html>
