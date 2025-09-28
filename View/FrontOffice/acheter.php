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
  <?php
include_once "../../config.php";
include_once '../../controller/commandeC.php';
include_once '../../Model/commande.php';

if(isset($_POST['acheter'])){
    $cc = new commandeC();;
    $c = new Commande(0, $_POST['nomP'], date("Y-m-d"), $_POST['nomC']);
    $cc->ajouter($c);
}else{
    ?>
    
    <form action="acheter.php" method="post">
    <input type="hidden" name="acheter" value="acheter" style="color: green;">
        <input type="hidden" name="nomP" value="<?= $_POST['nomP'] ?>">

        <label for="">nom client</label>
        <input type="text" name="nomC">
      
        <input type="submit" value="acheter" style="color: green;">
        
    
    
    
    <?php
}?>
    <img id="captcha-image" src="" alt="Captcha" />
    <span id="refresh-captcha">⟳ Générer un nouveau captcha</span>
    <form id="captcha-form">
      <label for="captcha-input">Entrez le code :</label>
      <input type="text" id="captcha-input" required />
      <button type="submit">Valider</button>
    </form>
    <p id="captcha-message"></p>
    <style>
  

form {
    
    border-radius: 8px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    padding: 20px;
    max-width: 400px;
    margin: 20px auto;
}

label {
    display: block;
    font-size: 14px;
    color: #333;
    margin-bottom: 8px;
}

input[type="text"],
input[type="submit"],
#captcha-input {
    width: calc(100% - 20px);
    padding: 10px;
    margin-bottom: 15px;
    border: 1px solid #ccc;
    border-radius: 4px;
    font-size: 14px;
    transition: all 0.3s ease;
}

input[type="text"]:focus,
#captcha-input:focus {
    border-color: #4CAF50;
    box-shadow: 0 0 5px rgba(76, 175, 80, 0.5);
}

input[type="submit"] {
    background-color: #4CAF50;
    color: white;
    border: none;
    cursor: pointer;
    font-size: 16px;
    text-transform: uppercase;
    transition: background-color 0.3s ease;
}

input[type="submit"]:hover {
    background-color: #45a049;
}

/* Styles pour le captcha */
#captcha-image {
    display: block;
    width: 30%;
    height: auto;
    margin: 15px 0;
    border: 1px solid #ccc;
    border-radius: 4px;
}

#refresh-captcha {
    display: inline-block;
    cursor: pointer;
    color: #4CAF50;
    font-size: 14px;
    text-decoration: underline;
    margin-bottom: 15px;
    transition: color 0.3s ease;
}

#refresh-captcha:hover {
    color: #388E3C;
}

/* Bouton de validation du captcha */
button[type="submit"] {
    background-color: #2196F3;
    color: white;
    border: none;
    padding: 10px 15px;
    border-radius: 4px;
    font-size: 16px;
    cursor: pointer;
    transition: background-color 0.3s ease;
}

button[type="submit"]:hover {
    background-color: #1976D2;
}

/* Animation des erreurs ou des états */
input:invalid {
    border-color: #F44336;
    animation: shake 0.3s;
}

@keyframes shake {
    0%, 100% {
        transform: translateX(0);
    }
    25% {
        transform: translateX(-5px);
    }
    50% {
        transform: translateX(5px);
    }
    75% {
        transform: translateX(-5px);
    }
}

    </style>
</center>
    <script>
      function generateCaptchaCode() {
        const characters =
          "ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789";
        let captcha = "";
        for (let i = 0; i < 6; i++) {
          captcha += characters.charAt(
            Math.floor(Math.random() * characters.length)
          );
        }
        return captcha;
      }

      function createCaptchaImage(captcha) {
        const canvas = document.createElement("canvas");
        const ctx = canvas.getContext("2d");
        canvas.width = 200;
        canvas.height = 60;

        ctx.fillStyle = "#f0f0f0";
        ctx.fillRect(0, 0, canvas.width, canvas.height);

        for (let i = 0; i < 5; i++) {
          ctx.strokeStyle = `rgb(${Math.random() * 255}, ${
            Math.random() * 255
          }, ${Math.random() * 255})`;
          ctx.beginPath();
          ctx.moveTo(
            Math.random() * canvas.width,
            Math.random() * canvas.height
          );
          ctx.lineTo(
            Math.random() * canvas.width,
            Math.random() * canvas.height
          );
          ctx.stroke();
        }

        ctx.font = "28px Arial";
        ctx.fillStyle = "#333";
        ctx.textBaseline = "middle";

        for (let i = 0; i < captcha.length; i++) {
          const x = 20 + i * 30;
          const y = 30 + (Math.random() * 10 - 5);
          const angle = Math.random() * 0.2 - 0.1;

          ctx.save();
          ctx.translate(x, y);
          ctx.rotate(angle);
          ctx.fillText(captcha[i], 0, 0);
          ctx.restore();
        }

        return canvas.toDataURL("image/png");
      }

      const captchaImageElement = document.getElementById("captcha-image");
      const refreshCaptchaElement = document.getElementById("refresh-captcha");
      const captchaForm = document.getElementById("captcha-form");
      const captchaInput = document.getElementById("captcha-input");
      const captchaMessage = document.getElementById("captcha-message");

      let currentCaptcha = generateCaptchaCode();

      captchaImageElement.src = createCaptchaImage(currentCaptcha);

      refreshCaptchaElement.addEventListener("click", () => {
        currentCaptcha = generateCaptchaCode();
        captchaImageElement.src = createCaptchaImage(currentCaptcha);
        captchaMessage.textContent = "";
        captchaMessage.style.color = "";
      });

      captchaForm.addEventListener("submit", (event) => {
  event.preventDefault(); // Empêche l'envoi du formulaire par défaut

  if (captchaInput.value === currentCaptcha) {
    captchaMessage.textContent = "Captcha valide !";
    captchaMessage.style.color = "green";

    // Redirection vers la page d'accueil
    setTimeout(() => {
      window.location.href = "index.php"; // Remplacez "index.php" par la page souhaitée
    }, 1000); // Délai avant redirection pour que le message soit visible
  } else {
    captchaMessage.textContent = "Captcha invalide. Veuillez réessayer.";
    captchaMessage.style.color = "red";
  }
  captchaInput.value = ""; // Réinitialise le champ d'entrée
});

    </script>
  
   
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