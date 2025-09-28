<?php
include "../Controller/EventController.php";
$eventC = new EventController();
$list = $eventC->eventList();
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Heritage Tunisie</title>
  <meta name="description" content="">
  <meta name="keywords" content="">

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

      <a href="index.html" class="logo d-flex align-items-center me-auto me-xl-0">
        <img src="assets/img/logo.png" alt="">
        <h1 class="sitename">Heritage Tunisie</h1>
      </a>

      <nav id="navmenu" class="navmenu">
        <ul>
          <li><a href="index.php" class="active">Home<br></a></li>
          <li class="dropdown"><a href="#"><span>Locations</span> <i
                class="bi bi-chevron-down toggle-dropdown"></i></a>
            <ul>
              <li><a href="#">Museums</a></li>
              <li><a href="#">Monuments</a></li>
              <li><a href="#">Archaeological Sites</a></li>
              <li><a href="#">Historic Towns</a></li>
              <li><a href="#">Nature</a></li>
            </ul>
          </li>
          <li><a href="InscritEvent.php">Events</a></li>
          <li><a href="#">About</a></li>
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

      <!-- Login Button -->
      <a href="./view/login.html" id="loginButton" class="login-button">Login</a>

    </div>
  </header>

  <main class="main">

    <!-- Hero Section -->
    <h1>Event List</h1>
    <table border>
        <tr>
            <th>Id</th>
            <th>Event Title</th>
            <th>Date</th>
            <th>Location</th>
            <th>Price</th>
            <th>Partenaire</th> <!-- Ajout de la colonne Partenaire -->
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
                <form method="POST" action="registerEventForm.php">
                    <input type="submit" name="register" value="Register">
                    <input type="hidden" value="<?= htmlspecialchars($event['id']); ?>" name="event_id">
                </form>
            </td>
        </tr>
        <?php
            }
        }
        ?>
    </table>

    </section><!-- /Hero Section -->

   
  </main>

  <footer id="footer" class="footer">

    <div class="container">
      <div class="copyright text-center ">
        <p>© <span>Copyright</span> <strong class="px-1 sitename">Heritage Tunisie</strong> <span>All Rights Reserved</span>
        </p>
      </div>
      <div class="social-links d-flex justify-content-center">
        <a href=""><i class="bi bi-twitter-x"></i></a>
        <a href=""><i class="bi bi-facebook"></i></a>
        <a href=""><i class="bi bi-instagram"></i></a>
        <a href=""><i class="bi bi-linkedin"></i></a>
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