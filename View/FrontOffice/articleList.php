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
// Include necessary files
require_once "../../Controller/articlesController.php";
require_once "../../Controller/commentaireController.php"; // Include the Comment Controller

// Initialize the controllers
$articleController = new ArticlesController();
$commentaireController = new CommentaireController();

// Get the search term from the URL parameter if set
$searchTerm = isset($_GET['search']) ? $_GET['search'] : '';

// Fetch the list of articles based on the search term
$articleList = $articleController->searchArticles($searchTerm); // Assume a searchArticles() method exists in the controller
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
 /* Styling for dark comment section */
 .comment-form {
      margin-top: 20px;
    }

    .comment-form textarea {
      width: 100%;
      padding: 10px;
      background-color: black;
      color: white;
      border: 1px solid #ccc;
      border-radius: 4px;
    }

    .comment-form textarea::placeholder {
      color: #aaa;
    }

    .comment-form button {
      background-color: #28a745;
      /* Green background */
      color: white;
      border: 1px solid #28a745;
      /* Border color matches the button */
      border-radius: 4px;
      padding: 5px 10px;
      width: 100%;
      cursor: pointer;
      /* Pointer cursor on hover */
      transition: background-color 0.3s, border-color 0.3s;
      /* Smooth transition */
    }

    .comment-form button:hover {
      background-color: #218838;
      /* Darker green for hover */
      border-color: #218838;
      /* Matches the hover background */
      color: white;
    }

    .card {
      background-color: black;
      color: white;
      border: 1px solid #444;
    }

    .card-title {
      color: #f5f5f5;
    }

    .card-text {
      color: #bbb;
    }

    .author-info {
      color: white;
      /* Set both author name and date color to white */
    }

    .search-bar {
      margin-bottom: 20px;
    }

    .search-bar input {
      width: 100%;
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 4px;
    }

    .search-message {
      margin-bottom: 20px;
      color: #f5f5f5;
      text-align: center;
    }
    .pagination {
    margin-top: 20px;
  }

  .pagination .btn {
    margin: 0 5px;
    padding: 10px 15px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
  }

  .pagination .btn-primary {
    background-color: #007bff;
    color: white;
  }

  .pagination .btn-secondary {
    background-color: #f1f1f1;
    color: #333;
  }

  .pagination .btn:hover {
    background-color: #0056b3;
    color: white;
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
  <div class="page-title" data-aos="fade">
      <div class="heading">
        <div class="container">
          <div class="row d-flex justify-content-center text-center">
            <div class="col-lg-8">
              <h1>Articles</h1>
            </div>
          </div>
        </div>
      </div>
    </div>
    <?php
// Include necessary files
require_once "../../Controller/articlesController.php";
require_once "../../Controller/commentaireController.php"; // Include the Comment Controller

// Initialize the controllers
$articleController = new ArticlesController();
$commentaireController = new CommentaireController();

// Get the search term from the URL parameter if set
$searchTerm = isset($_GET['search']) ? $_GET['search'] : '';

// Fetch the list of articles based on the search term
$articleList = $articleController->searchArticles($searchTerm); // Assume a searchArticles() method exists in the controller
?>
<section id="Articles" class="section">
  <div class="container">
    <!-- Search Form -->
    <form method="GET" action="articlesList.php" class="mb-4">
      <div class="input-group">
        <input type="text" class="form-control" id="searchInput" name="search" placeholder="Search articles..." value="<?= htmlspecialchars($searchTerm) ?>">
        
      </div>
    </form>

    <!-- Display Search Message -->
    <?php if ($searchTerm): ?>
      <div class="search-message">
        <p>Showing results for: <strong><?= htmlspecialchars($searchTerm); ?></strong></p>
        <?php if (empty($articleList)): ?>
          <p>No articles found matching your search.</p>
        <?php endif; ?>
      </div>
    <?php endif; ?>

    <div class="row" id="articleContainer" data-aos="fade-up" data-aos-delay="300">
  <?php if (!empty($articleList)) : ?>
    <?php foreach ($articleList as $article) : ?>
      <div class="col-md-6 col-lg-4 mb-4 article-card" data-title="<?= htmlspecialchars(strtolower($article['titre_art'])); ?>">
        <div class="card h-100">
          <div class="card-body d-flex flex-column">
            <h5 class="card-title"><?= htmlspecialchars($article['titre_art']); ?></h5>
            <p class="card-text text-muted">
              <small class="author-info">
                Author: <?= htmlspecialchars($article['nom_user']); ?> |
                <?= (new DateTime($article['date']))->format('d-m-Y'); ?>
              </small>
            </p>
            <p class="card-text"><?= nl2br(htmlspecialchars($article['contenu'])); ?></p>
            <div class="mt-auto">
              <!-- Comment Form -->
              <form action="addCommentaire.php" method="POST" class="comment-form">
                <input type="hidden" name="article" value="<?= htmlspecialchars($article['id']); ?>" />
                <textarea name="contenu" rows="2" placeholder="Write your comment..."></textarea>
                <button type="submit" class="btn">Submit Comment</button>
              </form>
              <!-- Button to view comments -->
              <a href="commentaireList.php?article_id=<?= htmlspecialchars($article['id']); ?>" class="btn btn-info mt-2">View Comments</a>
              <!-- Update Article Button -->
              <a href="UpdatesArticles.php?id=<?= htmlspecialchars($article['id']); ?>" class="btn btn-warning mt-2">Update Article</a>
            </div>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  <?php else : ?>
    <div class="col-12">
      <p class="text-center">No articles found.</p>
    </div>
  <?php endif; ?>
</div>

    <p id="noArticlesMessage" style="display: none; color: red; text-align: center;">
  No articles found matching your search.
</p>

  </div>
</section>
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
  <script src="https://cdn.jsdelivr.net/npm/@tensorflow/tfjs"></script>
  <script src="https://cdn.jsdelivr.net/npm/@tensorflow-models/toxicity"></script>

  <!-- Main JS File -->
  <script src="assets/js/main.js"></script>
  <script src="./controller/index.js"></script>


  <script>
  document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('searchInput');
    const articleContainer = document.getElementById('articleContainer');
    const articles = articleContainer.querySelectorAll('.article-card');
    const noArticlesMessage = document.getElementById('noArticlesMessage'); // Message container

    searchInput.addEventListener('input', function () {
      const filter = searchInput.value.toLowerCase().trim();
      let articlesFound = false; // Track if any articles match

      if (filter === '') {
        // Show all articles and hide the "no articles found" message
        articles.forEach(article => {
          article.style.display = '';
        });
        noArticlesMessage.style.display = 'none';
        return;
      }

      // Filter articles
      articles.forEach(article => {
        const title = article.getAttribute('data-title');
        if (title.includes(filter)) {
          article.style.display = '';
          articlesFound = true; // At least one article matches
        } else {
          article.style.display = 'none';
        }
      });

      // Show "no articles found" message if no matches are found
      noArticlesMessage.style.display = articlesFound ? 'none' : 'block';
    });
  });
</script>


<script>
  document.addEventListener('DOMContentLoaded', function () {
    const forms = document.querySelectorAll('.comment-form'); // Select all comment forms
    const threshold = 0.1; // Confidence threshold for toxicity detection

    // Load the Toxicity model
    toxicity.load(threshold).then(model => {
      forms.forEach(form => {
        form.addEventListener('submit', async function (event) {
          const textarea = form.querySelector('textarea');
          const comment = textarea.value.trim();

          // Check if the comment is empty
          if (comment === '') {
            alert('Comment cannot be empty.');
            event.preventDefault();
            return;
          }

          event.preventDefault(); // Prevent form submission initially
          
          try {
            // Classify the comment for toxicity
            const predictions = await model.classify(comment);
            let isToxic = false;

            // Check for any toxic results with a confidence above the threshold
            predictions.forEach(prediction => {
              if (prediction.results[0].match) {
                isToxic = true;
              }
            });

            if (isToxic) {
              alert('inappropriate  language detected.');
            } else {
              // If not toxic, manually submit the form
              form.submit();
            }
          } catch (error) {
            console.error('Error classifying the comment:', error);
            alert('There was an issue processing your comment. Please try again.');
          }
        });
      });
    }).catch(error => {
      console.error('Error loading the toxicity model:', error);
      alert('Comment moderation is temporarily unavailable. Please try again later.');
    });
  });
</script>
<script>
  document.addEventListener('DOMContentLoaded', function () {
    const articlesPerPage = 6; // Number of articles per page
    const articleContainer = document.getElementById('articleContainer');
    const paginationContainer = document.createElement('div'); // Pagination container
    paginationContainer.className = 'pagination text-center';
    articleContainer.insertAdjacentElement('afterend', paginationContainer);

    // Get all articles
    const articles = Array.from(articleContainer.querySelectorAll('.article-card'));
    let filteredArticles = articles; // Start with all articles
    let currentPage = 1;

    // Function to display a specific page of filtered articles
    function displayPage(page) {
      const startIndex = (page - 1) * articlesPerPage;
      const endIndex = startIndex + articlesPerPage;

      // Show only the filtered articles in the current page range
      filteredArticles.forEach((article, index) => {
        article.style.display = index >= startIndex && index < endIndex ? '' : 'none';
      });

      // Update the pagination UI
      updatePagination(page);
    }

    // Function to create and update pagination buttons
    function updatePagination(activePage) {
      const totalPages = Math.ceil(filteredArticles.length / articlesPerPage);
      paginationContainer.innerHTML = ''; // Clear existing pagination buttons

      for (let i = 1; i <= totalPages; i++) {
        const pageButton = document.createElement('button');
        pageButton.textContent = i;
        pageButton.className = 'page-btn btn';
        if (i === activePage) {
          pageButton.classList.add('btn-primary');
        } else {
          pageButton.classList.add('btn-secondary');
        }
        pageButton.addEventListener('click', () => {
          currentPage = i;
          displayPage(i);
        });
        paginationContainer.appendChild(pageButton);
      }

      // Show no articles message if no articles match
      const noArticlesMessage = document.getElementById('noArticlesMessage');
      noArticlesMessage.style.display = filteredArticles.length === 0 ? 'block' : 'none';
    }

    // Function to filter articles based on search input
    function filterArticles(searchTerm) {
      const filter = searchTerm.toLowerCase().trim();
      filteredArticles = articles.filter(article => {
        const title = article.getAttribute('data-title');
        return title.includes(filter);
      });

      // Reset to page 1 after filtering and display updated articles
      currentPage = 1;
      displayPage(currentPage);
    }

    // Event listener for search input
    const searchInput = document.getElementById('searchInput');
    searchInput.addEventListener('input', function () {
      filterArticles(searchInput.value);
    });

    // Initialize the first page with all articles
    displayPage(1);
  });
</script>


  
  
</body>

</html>