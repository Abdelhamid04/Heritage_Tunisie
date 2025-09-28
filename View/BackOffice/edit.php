<?php
include('../../db_connect.php'); 
include('../../Model/Site.php'); 
include('../../Model/Categories.php'); 

$siteModel = new Site($pdo);
$categoriesModel = new Categories($pdo);

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $site = $siteModel->getSiteById($id);
    if (!$site) {
        die('Site non trouvé.');
    }
} else {
    die('ID du site non spécifié.');
}

$categories = $categoriesModel->getAllCategories();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier le Site</title>
    <link rel="stylesheet" href="../../assets/css/style_add2.css">
    <link rel="stylesheet" href="index.css">
    <style>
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
<?php include 'sidebar.php';?>
<div class="main-content">
    <div class="main-header">
    <h1>Modifier le Site</h1>
</div>
<div class="main-section" id="content">
    <form action="../../controller/SiteController.php" method="post" enctype="multipart/form-data" onsubmit="return validateUpdateForm()">
        <input type="hidden" name="id" value="<?php echo htmlspecialchars($site['id']); ?>">
        
        <label for="title">Titre:</label>
        <input type="text" name="title" value="<?php echo htmlspecialchars($site['title']); ?>" >

        <label for="description">Description:</label>
        <textarea name="description" ><?php echo htmlspecialchars($site['description']); ?></textarea>

        <label for="image">Image:</label>
        <input type="file" name="image">

        <label for="google_street_view_link">Lien Google Street View :</label>
        <input type="text" id="google_street_view_link" name="google_street_view_link" value="<?php echo htmlspecialchars($site['google_street_view_link']); ?>" placeholder="https://www.google.com/maps/@...">

        <label for="category">Catégorie :</label>
        <select id="category" name="category_id" >
            <?php foreach ($categories as $category): ?>
                <option value="<?php echo htmlspecialchars($category['id']); ?>" <?php echo ($site['category_id'] == $category['id']) ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($category['name']); ?>
                </option>
            <?php endforeach; ?>
        </select>

        <button type="submit" name="action" value="update">Mettre à jour</button>
    </form>
            </div>
            <script>
                function validateUpdateForm() {
    // Récupération des champs du formulaire
    const title = document.querySelector('input[name="title"]').value.trim();
    const description = document.querySelector('textarea[name="description"]').value.trim();
    const googleLink = document.getElementById('google_street_view_link').value.trim();
    const category = document.getElementById('category').value;

    // Vérifie si le titre est rempli
    if (!title) {
        alert("Veuillez saisir un titre pour le site.");
        return false;
    }

    // Vérifie si la description est remplie
    if (!description) {
        alert("Veuillez saisir une description pour le site.");
        return false;
    }

    // Vérifie si une catégorie est sélectionnée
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