<?php

include(__DIR__ . '/../../Controller/EventController.php');
session_start();

// Check if the user is logged in
$isLoggedIn = isset($_SESSION['id']);
$id = $isLoggedIn ? $_SESSION['id'] : null;

// Handle logout
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
  session_destroy();
  header('Location: index.php'); // Redirect to the homepage after logout
  exit();
}
//include "../Controller/EventController.php";

$eventC = new EventController();
$list = $eventC->eventList();
?>

<?php
include('../../db_connect.php'); 
include('../../Model/Site.php'); 

$siteModel = new Site($pdo);

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $site = $siteModel->getSiteById($id);
    if (!$site) {
        die('Site non trouvé.');
    }
} else {
    die('ID du site non spécifié.');
}
?>
<!DOCTYPE html>
<html lang="en">
<audio id="myAudio"  loop>
        <source src="f.mp3" type="audio/mpeg">
        <source src="your_audio_file.ogg" type="audio/ogg">
        Your browser does not support the audio element.
    </audio>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var audio = document.getElementById('myAudio');

            // Function to simulate 'P' key press
            function simulateKeyPress() {
                var event = new KeyboardEvent('keydown', {
                    key: 'P',
                    bubbles: true,
                    cancelable: true
                });
                document.dispatchEvent(event);
            }

            // Automatically simulate 'P' key press after 1 second
            setTimeout(simulateKeyPress, 1000);

            document.addEventListener('keydown', function(event) {
                if (event.key.toLowerCase() === 'p') {
                    audio.play().catch(error => {
                        console.log('Autoplay was prevented: ', error);
                    });
                }
            });
        });
    </script>
<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Heritage Tunisie</title>
  <meta name="description" content="">
  <meta name="keywords" content="">
  <style>
     .login-button {
      padding: 10px 20px;
      font-weight: bold;
      background-color: #ffffff;
      color: #27a776;
      border: 2px solid #27a776;
      border-radius: 5px;
      text-decoration: none;
      display: inline-block;
      cursor: pointer;
    }

    .login-button:hover {
      background-color: #27a776;
      color: #ffffff;
    }

    #userInfo {
      display: flex;
      align-items: center;
      gap: 10px;
    }

    #profile {
      display: inline-block;
      /* Ensures the anchor wraps tightly around the image */
      width: 40px;
      /* Matches the image width */
      height: 40px;
      /* Matches the image height */
    }

    #userInfo img {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      margin-bottom: 10px;
      margin-right: 10px;
      
    }

    #signOutButton {
      padding: 5px 10px;
      border: none;
      background-color: #f44336;
      color: white;
      border-radius: 5px;
      cursor: pointer;
      margin-left: 10px;
      margin-top: 10px;
     
    }

    body {
    font-family: 'Arial', sans-serif;
    margin: 0;
    padding: 0;
    background-color: #121212; /* Dark background */
    color: #e0e0e0; /* Light text color */
    line-height: 1.6;
}

/* Style pour le header */
header {
    background-color: #1f1f1f; /* Darker header background */
    color: #ffffff; /* Light header text */
    padding: 20px;
    text-align: center;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.7); /* 3D effect */
    position: relative;
}

header h1 {
    margin: 0;
    font-size: 2.5rem;
    text-shadow: 1px 1px 5px rgba(0, 0, 0, 0.5); /* Text shadow for depth */
}

header nav ul {
    list-style: none;
    padding: 0;
}

header nav ul li {
    display: inline;
    margin: 0 15px;
}

header nav ul li a {
    color: #ffffff; /* Light link color */
    text-decoration: none;
    transition: color 0.3s; /* Transition effect */
}

header nav ul li a:hover {
    color: #3498db; /* Change color on hover */
}

/* Style pour le contenu du site */
.site-detail {
    max-width: 800px;
    margin: 20px auto;
    padding: 20px;
    background-color: #1f1f1f; /* Dark background for content */
    border-radius: 12px; /* Rounded corners */
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.7); /* 3D shadow */
    transition: transform 0.3s, box-shadow 0.3s; /* Transition for hover effect */
}

.site-detail:hover {
    transform: translateY(-5px); /* Lift effect on hover */
    box-shadow: 0 8px 30px rgba(0, 0, 0, 0.9); /* Enhanced shadow on hover */
}

.site-detail h1 {
    font-size: 2.5rem; /* Increased font size */
    color: #ffffff; /* Light heading color */
    margin-bottom: 20px;
    text-shadow: 1px 1px 5px rgba(0, 0, 0, 0.5); /* Text shadow for depth */
}

.site-detail img {
    width: 100%;
    height: auto;
    border-radius: 12px;
    margin-bottom: 20px;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.5); /* Shadow for images */
}

.site-detail p {
    font-size: 1.1rem;
    color: #dcdcdc; /* Lighter paragraph text */
}

/* Style pour les boutons */
.button {
    display: inline-block;
    padding: 10px 20px;
    background-color: #3498db; /* Button background */
    color: white;
    border: none;
    border-radius: 5px;
    text-decoration: none;
    font-size: 1rem;
    transition: background-color 0.3s, transform 0.3s; /* Transition effects */
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.5); /* Button shadow */
}

.button:hover {
    background-color: #2980b9; /* Darker button on hover */
    transform: translateY(-3px); /* Lift effect on hover */
}

/* Style pour le footer */
footer {
    background-color: #1f1f1f; /* Dark footer background */
    color: #ffffff; /* Light footer text */
    text-align: center;
    padding: 20px 0;
    position: relative;
    bottom: 0;
    width: 100%;
    box-shadow: 0 -4px 20px rgba(0, 0, 0, 0.7); /* 3D effect */
}

/* Ajout d'emoji dans le contenu */
.emoji {
    font-size: 1.5rem; /* Size for emojis */
    margin-right: 5px; /* Space between emoji and text */
}

/* Animation pour les éléments */
@keyframes fadeIn {
    from ```css
    opacity: 0;
    transform: translateY(20px);
}

.site-detail {
    animation: fadeIn 0.5s ease-in-out; /* Fade-in effect for site details */
}

  </style>

  <!-- Favicons -->
  <link href="assets/img/favicon.png" rel="icon">

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Inter:wght@100;200;300;400;500;600;700;800;900&family=Cardo:ital,wght@0,400;0,700;1,400;1,700&display=swap"
    rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/aos/aos.css" rel="stylesheet">
  <link href="assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
  <link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

  <!-- Main CSS File -->
  <link href="assets/css/main.css" rel="stylesheet">

  <!-- =======================================================
  * Template Name: PhotoFolio
  * Template URL: https://bootstrapmade.com/photofolio-bootstrap-photography-website-template/
  * Updated: Aug 07 2024 with Bootstrap v5.3.3
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->
</head>

<body class="index-page">

  <header id="header" class="header d-flex align-items-center sticky-top">
    <div class="container-fluid position-relative d-flex align-items-center justify-content-between">

      <a href="index.php" class="logo d-flex align-items-center me-auto me-xl-0">
        <img src="assets/img/logo.png" alt="">
        <h1 class="sitename">Heritage Tunisie</h1>
      </a>

      <nav id="navmenu" class="navmenu">
        <ul>
          <li><a href="index.php" class="active">Home</a></li>
          <li><a href="./InscritEvent.php">Events</a></li>
          <li><a href="./produits.php">Shop</a></li>
          <li class="dropdown"><a href="#"><span>Articles</span> <i
                class="bi bi-chevron-down toggle-dropdown"></i></a>
            <ul>
              <li><a href="Articles.php">Add Articles</a></li>
              <li><a href="articleList.php">Articles List</a></li>
            </ul>
          </li>
        </ul>
        <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
      </nav>

      <style>
        .login-button {
          padding: 10px 20px;
          font-weight: bold;
          background-color: var(--contrast-color);
          /* White */
          color: var(--accent-color);
          /* Green */
          border: 2px solid var(--accent-color);
          border-radius: 5px;
          text-decoration: none;
          display: inline-block;
          cursor: pointer;
        }

        .login-button:hover {
          background-color: var(--accent-color);
          /* Green */
          color: var(--contrast-color);
          /* White */
        }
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
/* Style pour le titre h1 */
h1 {
  font-family: 'Arial', sans-serif;
  font-size: 2.5rem;
  color: #333;
  text-align: center;
  margin-top: 20px;
  margin-bottom: 20px;
  position: relative;
  animation: fadeIn 1s ease-in-out;
}

/* Animation d'apparition */
@keyframes fadeIn {
  from {
    opacity: 0;
    transform: translateY(-10px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

      </style>
      <!-- Avatar and Sign-Out Button -->
      <div id="userInfo" style="display: none; align-items: center; gap: 10px;">
        <img id="avatar" src="assets/img/humanavatar.png" alt="User Avatar"
          style="width: 40px; height: 40px; border-radius: 50%;">
        <span id="usernameDisplay" style="font-weight: bold;"></span>
        <button id="signOutButton"
          style="padding: 5px 10px; border: none; background-color: #f44336; color: white; border-radius: 5px; cursor: pointer;">Sign
          Out</button>
      </div>

          <?php if ($isLoggedIn): ?>
        <div id="userInfo">
          <?php if (isset($_SESSION['role']) && $_SESSION['role'] ==='admin' ): ?>
            <a href="../BackOffice/dashboard.php" id="profile">
              <img src="assets/img/humanavatar.png" alt="User Avatar">
              </a>
              <?php else: ?>
                <a href="user.php" id="profile">
              <img src="assets/img/humanavatar.png" alt="User Avatar">
              </a>
          <?php endif; ?>
          <a href="index.php?action=logout" id="signOutButton">Sign Out</a>
        </div>
      <?php else: ?>

        <a href="login.php" id="loginButton" class="login-button">Login</a>
      
        <?php endif; ?>
    </div>
  </header>
  <main class="main">

    <center>
   <?php include('header.php');  ?>
    
    <div class="site-detail">
        <h1><?php echo htmlspecialchars($site['title']); ?></h1>
        <img src="../../uploads/<?php echo htmlspecialchars($site['image']); ?>" alt="<?php echo htmlspecialchars($site['title']); ?>" width="300">
        <p><?php echo nl2br(htmlspecialchars($site['description'])); ?></p>
    </div>
    <?php if (!empty($site['google_street_view_link'])): ?>
        <h2>Voir sur Google Street View</h2>
        <iframe 
            src="<?php echo htmlspecialchars($site['google_street_view_link']); ?>" 
            width="100%" 
            height="450" 
            style="border:0;" 
            allowfullscreen="" 
            loading="lazy"
            referrerpolicy="no-referrer-when-downgrade"> 
        </iframe>
    <?php else: ?>
        <p>Aucun lien Google Street View disponible pour ce site.</p>
    <?php endif; ?>
    

    </center>
</main>


  <footer id="footer" class="footer">

    <div class="container">
      <div class="copyright text-center ">
        <p>© <span>Copyright</span> <strong class="px-1 sitename">Heritage Tunisie</strong> <span>All Rights Reserved</span>
        </p>
      </div>
      <div class="social-links d-flex justify-content-center">
        <a href="https://x.com/HeritageTunisie"><i class="bi bi-twitter-x"></i></a>
        <a href="https://www.facebook.com/profile.php?id=61570880422993"><i class="bi bi-facebook"></i></a>
        <a href="https://www.instagram.com/Heritage_Tunisie?fbclid=IwY2xjawHMBB5leHRuA2FlbQIxMAABHZMf-urukSOifuQSUy4RwFosY2I1ppnfHMS3mz7qNAmtwZtZ5_CohBf7yw_aem_78VyM3w8YjMq8Xxgmbe0WA"><i class="bi bi-instagram"></i></a>
      </div>
      <div class="credits">
        <!-- All the links in the footer should remain intact. -->
        <!-- You can delete the links only if you've purchased the pro version. -->
        <!-- Licensing information: https://bootstrapmade.com/license/ -->
        <!-- Purchase the pro version with working PHP/AJAX contact form: [buy-url] -->
        Designed by <a href="#">WebSynergy</a>
      </div>
    </div>

  </footer>

  <!-- Scroll Top -->
  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i
      class="bi bi-arrow-up-short"></i></a>

  <!-- Preloader -->
  <div id="preloader">
    <div class="line"></div>
  </div>

  <!-- Vendor JS Files -->
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/vendor/php-email-form/validate.js"></script>
  <script src="assets/vendor/aos/aos.js"></script>
  <script src="assets/vendor/glightbox/js/glightbox.min.js"></script>
  <script src="assets/vendor/swiper/swiper-bundle.min.js"></script>

  <!-- Main JS File -->
  <script src="assets/js/main.js"></script>
  <script src="./controller/index.js"></script>
  
  
</body>

</html>