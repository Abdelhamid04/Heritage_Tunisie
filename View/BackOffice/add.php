<?php
include('../../db_connect.php');
include('../../Model/Categories.php'); 
$categoriesModel = new Categories($pdo);
$categories = $categoriesModel->getAllCategories();
?>
<?php include 'sidebar.php';?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un site</title>
    <link rel="stylesheet" href="../../assets/css/style_add2.css">
    <script src="../../assets/js/main.js"></script>
    <link rel="stylesheet" href="index.css">
    <style>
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


    </style>
</head>
<body>
<div class="main-content">
<div class="main-header">
    <h1>Ajouter un site</h1>
    </div>
    <div class="main-section" id="content">
    <form action="../../controller/SiteController.php" method="post" enctype="multipart/form-data" onsubmit="return validateForm()">
        <fieldset>
            <legend>Ajouter un site</legend>

            <label for="title">Titre du site :</label>
            <input type="text" id="title" name="title">

            <label for="image">Image du site :</label>
            <input type="file" id="image" name="image" accept="image/*">

            <label for="description">Description :</label>
            <textarea id="description" name="description" rows="5"></textarea>

            <label for="google_street_view_link">Lien Google Street View :</label>
            <input type="text" id="google_street_view_link" name="google_street_view_link" placeholder="https://www.google.com/maps/@...">

            <label for="category">Catégorie :</label>
            <select id="category" name="category_id">
                <option value="">Sélectionnez une catégorie</option>
                <?php foreach ($categories as $category): ?>
                    <option value="<?php echo htmlspecialchars($category['id']); ?>">
                        <?php echo htmlspecialchars($category['name']); ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <input type="hidden" name="action" value="add">
            <button type="submit">Ajouter le site</button>
            <button type="reset">Réinitialiser</button>
        </fieldset>
    </form>
                </div>
                <script>
                    function validateForm() {
    // Récupération des éléments du formulaire
    const title = document.getElementById('title').value.trim();
    const image = document.getElementById('image').files[0];
    const description = document.getElementById('description').value.trim();
    const googleLink = document.getElementById('google_street_view_link').value.trim();
    const category = document.getElementById('category').value;

    // Vérifie si le titre est rempli
    if (!title) {
        alert("Veuillez saisir un titre pour le site.");
        return false;
    }

    // Vérifie si une image est sélectionnée et si c'est une image valide
    if (!image) {
        alert("Veuillez sélectionner une image pour le site.");
        return false;
    } else if (!['image/jpeg', 'image/png', 'image/gif', 'image/webp'].includes(image.type)) {
        alert("Le fichier doit être une image (JPEG, PNG, GIF, WebP).");
        return false;
    }

    // Vérifie si la description est remplie
    if (!description) {
        alert("Veuillez saisir une description pour le site.");
        return false;
    }

    // Vérifie si le lien Google Street View est valide

    // Vérifie si une catégorie a été sélectionnée
    if (!category) {
        alert("Veuillez sélectionner une catégorie.");
        return false;
    }

    // Si tout est valide
    return true;
}

// Fonction pour valider une URL
function isValidURL(url) {
    const pattern = new RegExp(
        '^(https?:\\/\\/)?' + // Protocole
        '((([a-z\\d]([a-z\\d-]*[a-z\\d])*)\\.?)+[a-z]{2,}|' + // Nom de domaine
        '((\\d{1,3}\\.){3}\\d{1,3}))' + // Adresse IP
        '(\\:\\d+)?(\\/[-a-z\\d%_.~+]*)*' + // Port et chemin
        '(\\?[;&a-z\\d%_.~+=-]*)?' + // Query string
        '(\\#[-a-z\\d_]*)?$', // Fragment
        'i'
    );
    return !!pattern.test(url);
}

                </script>
</body>
</html>