<?php
include "../../Model/Event.php";
include "../../Controller/EventController.php";

if (
    isset($_POST["title"]) && $_POST["date"] && $_POST["location"] && $_POST["price"] && $_POST["partenaire"]
) {
    if (
        !empty($_POST["title"]) && !empty($_POST["date"]) && !empty($_POST["location"]) && !empty($_POST["price"]) && !empty($_POST["partenaire"])
    ) {
        $event = new Event(
            null,
            $_POST["title"],
            $_POST["date"],
            $_POST["location"],
            $_POST["price"],
            $_POST["partenaire"]
        );
        $eventC = new EventController();
        $eventC->addEvent($event);
        header('Location: EventList.php');
    }
    
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Heritage Tunisie Admin Dashboard</title>
   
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

/* General Form Styling */
form {
  background-color: #1e1e1e; /* Dark background for the form */
  padding: 20px;
  border-radius: 8px;
  box-shadow: 0 2px 4px rgba(0, 0, 0, 0.5); /* Soft shadow */
  max-width: 600px;
  margin: 0 auto;
  color: #fff;
}

form h2 {
  color: #16a085; /* Green for section title */
  margin-bottom: 20px;
}

form label {
  display: block;
  font-size: 14px;
  color: #ccc; /* Light gray color for labels */
  margin-bottom: 5px;
}

form input[type="text"],
form input[type="email"],
form input[type="date"],
form input[type="number"],
form textarea {
  width: 100%;
  padding: 12px;
  margin: 10px 0 20px;
  border: 1px solid #ccc;
  border-radius: 5px;
  font-size: 14px;
  background-color: #333; /* Dark background for inputs */
  color: #fff; /* White text in inputs */
}

form input[type="text"]:focus,
form input[type="email"]:focus,
form input[type="date"]:focus,
form input[type="number"]:focus,
form textarea:focus {
  border-color: #5cb85c; /* Green border on focus */
  outline: none;
}

form textarea {
  resize: vertical;
  min-height: 100px;
}

form input[type="submit"] {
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

form input[type="submit"]:hover {
  background-color: #4cae4c; /* Darker green on hover */
}

/* Responsive */
@media (max-width: 768px) {
  .main-section form,
  form {
    width: 90%;
  }

  form input[type="submit"] {
    width: 100%;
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
    <div class="main-section" id="content">
      <h2>Create Event</h2>
      <p>Form to create a new cultural event.</p>
    
    <div class="container">
        <form name="eventForm" method="post" action="" onsubmit="return validateForm()">
            <label for="title">Event Title:</label>
            <input type="text" name="title">
            
            <label for="date">Event Date:</label>
            <input type="date" name="date">
            
            <label for="location">Event Location:</label>
            <input type="text" name="location">
            
            <label for="price">Event Price:</label>
            <input type="number" name="price">

            <label for="partenaire">Partenaire ID:</label>
            <input type="number" name="partenaire">
            
            <input type="submit" value="Save Event">
        </form>
  </div>
  </div>
    <footer class="footer">
      © 2024 Heritage Tunisie. Preserving Tunisia's Legacy.
    </footer>
  </div>
    <script>
          const navLinks = document.querySelectorAll('.sidebar a');
    const content = document.getElementById('content');

    

    

    
    


        function validateForm() {
            let title = document.forms["eventForm"]["title"].value;
            let date = document.forms["eventForm"]["date"].value;
            let location = document.forms["eventForm"]["location"].value;
            let price = document.forms["eventForm"]["price"].value;
            let partenaire = document.forms["eventForm"]["partenaire"].value;

            if (title == "") {
                alert("Title must be filled out");
                return false;
            }
            if (date == "") {
                alert("Date must be filled out");
                return false;
            }
            if (location == "") {
                alert("Location must be filled out");
                return false;
            }
            if (price == "" || isNaN(price) || price <= 0) {
                alert("Please enter a valid price");
                return false;
            }
            if (partenaire == "" || isNaN(partenaire) || partenaire <= 0) {
                alert("Please select a valid partenaire ID");
                return false;
            }
            return true;
        }
    </script>
    
</body>
</html>
