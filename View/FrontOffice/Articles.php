<?php
// Include necessary files
include "../../Model/articles.php";
include "../../controller/articlesController.php";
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

// Initialize variables for error messages
$errorMessage = "";

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["Titre"], $_POST["Contenu"])) {
        if (!empty($_POST["Titre"]) && !empty($_POST["Contenu"])) {
            // Create an article object for adding a new article
            $article = new Articles(null, $_POST["Titre"], $_POST["Contenu"], null);

            // Initialize the controller and add the article
            $articleC = new ArticlesController();
            $articleC->addArticle($article);

            // Redirect to the homepage or another page after adding
            header("Location: index.php"); // Or redirect to the article list page
            exit;
        } else {
            $errorMessage = "All fields are required.";
        }
    }
}

// Fetch event list
$eventC = new EventController();
$list = $eventC->eventList();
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

    <!-- Favicons -->
    <link href="assets/img/favicon.png" rel="icon">

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com" rel="preconnect">
    <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&family=Inter:wght@400;700&display=swap" rel="stylesheet">

    <!-- Vendor CSS Files -->
    <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/vendor/aos/aos.css" rel="stylesheet">
    <link href="assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
    <link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

    <!-- Main CSS File -->
    <link href="assets/css/main.css" rel="stylesheet">

    <style>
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
 

        table {
            width: 100%;
            margin-top: 20px;
            border-collapse: collapse;
            background-color: #1e1e1e;
            color: #ccc;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.5);
            border-radius: 8px;
            overflow: hidden;
        }

        th {
            background-color: #16a085;
            padding: 10px;
            text-align: center;
            font-size: 16px;
            font-weight: bold;
            color: white;
        }

        td {
            padding: 12px;
            text-align: center;
            border-bottom: 1px solid #444;
        }

        tr:hover {
            background-color: #333;
        }

        tbody tr:nth-child(even) {
            background-color: #2c2c2c;
        }
    </style>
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
        <?php if ($isLoggedIn): ?>
            <div id="userInfo">
                <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                    <a href="../BackOffice/dashboard.php" id="profile">
                        <img src="assets/img/humanavatar.png" alt="User Avatar">
                    </a>
                <?php else: ?>
                    <a href="user.php" id="profile">
                        <img src="assets/img/humanavatar.png" alt="User Avatar">
                    </a>
                <?php endif; ?>
                <a href="index.php?action=logout" id="signOutButton" class="login-button">Sign Out</a>
            </div>
        <?php else: ?>
            <a href="login.php" id="loginButton" class="login-button">Login</a>
        <?php endif; ?>
    </div>
</header>

<main class="main">
    <section id="Articles" class="contact section">
        <div class="container">
            <?php if (!empty($errorMessage)): ?>
                <div class="alert alert-danger">
                    <?= htmlspecialchars($errorMessage); ?>
                </div>
            <?php endif; ?>

            <form method="post" class="php-email-form" data-aos="fade-up" data-aos-delay="300">
                <div class="row gy-4">
                    <div class="col-md-12">
                        <input type="text" class="form-control" name="Titre" placeholder="Title" required>
                    </div>
                    <div class="col-md-12">
                        <textarea class="form-control" name="Contenu" rows="10" placeholder="Content" required></textarea>
                    </div>
                    <div class="col-md-12 text-center">
                        <button type="submit">Add Article</button>
                    </div>
                </div>
            </form>
        </div>
    </section>
</main>

<footer id="footer" class="footer">
    <div class="container">
        <div class="copyright text-center">
            <p>© <strong>Heritage Tunisie</strong> All Rights Reserved</p>
        </div>
        <div class="social-links d-flex justify-content-center">
        <a href="https://x.com/HeritageTunisie"><i class="bi bi-twitter-x"></i></a>
        <a href="https://www.facebook.com/profile.php?id=61570880422993"><i class="bi bi-facebook"></i></a>
        <a href="https://www.instagram.com/Heritage_Tunisie?fbclid=IwY2xjawHMBB5leHRuA2FlbQIxMAABHZMf-urukSOifuQSUy4RwFosY2I1ppnfHMS3mz7qNAmtwZtZ5_CohBf7yw_aem_78VyM3w8YjMq8Xxgmbe0WA"><i class="bi bi-instagram"></i></a>
      </div>
        <div class="credits">
            Designed by <a href="#">WebSynergy</a>
        </div>
    </div>
</footer>

<a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

<script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="assets/vendor/aos/aos.js"></script>
<script src="assets/vendor/glightbox/js/glightbox.min.js"></script>
<script src="assets/vendor/swiper/swiper-bundle.min.js"></script>
<script src="assets/js/main.js"></script>
</body>
</html>
