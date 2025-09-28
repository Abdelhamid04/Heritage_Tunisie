<?php
include "../../Model/Partenaire.php";
include "../../Controller/PartenaireController.php";

if (
    isset($_POST["nom"]) && isset($_POST["email"]) && isset($_POST["description"])
) {
    if (
        !empty($_POST["nom"]) && !empty($_POST["email"]) && !empty($_POST["description"])
    ) {
        $partenaire = new Partenaire(null, $_POST["nom"], $_POST["email"], $_POST["description"]);
        $partenaireC = new PartenaireController();
        $partenaireC->addPartenaire($partenaire);
        header('Location: PartenaireList.php');
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Heritage Tunisie Admin Dashboard</title>
</head>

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

<body>
<?php include 'sidebar.php';?>

 <!-- Main Content -->
  <div class="main-content">
    <div class="main-header">
      <h1>Welcome to Heritage Tunisie</h1>
    </div>
    <div class="main-section" id="content">
        <h2>Add Partner</h2>
        <p>Form to add a new partner.</p>
        <form name="partenaireForm" method="post" action="" onsubmit="return validateForm()">
            <label for="nom">Nom du Partenaire:</label>
            <input type="text" name="nom">

            <label for="email">Email du Partenaire:</label>
            <input type="email" name="email">

            <label for="description">Description:</label>
            <textarea name="description" rows="4"></textarea>

            <input type="submit" value="Enregistrer Partenaire">
        </form>
    </div>
    <footer class="footer">
      © 2024 Heritage Tunisie. Preserving Tunisia's Legacy.
    </footer>
  </div>
</body>
<script>
    const content = document.getElementById('content');

    

function validateForm() {
        let nom = document.forms["partenaireForm"]["nom"].value;
        let email = document.forms["partenaireForm"]["email"].value;
        let description = document.forms["partenaireForm"]["description"].value;

        if (nom == "") {
            alert("Le nom doit être rempli.");
            return false;
        }
        if (email == "" || !email.includes("@")) {
            alert("Veuillez entrer une adresse e-mail valide.");
            return false;
        }
        if (description == "") {
            alert("La description doit être remplie.");
            return false;
        }
        return true;
    }
    </script>
</html>