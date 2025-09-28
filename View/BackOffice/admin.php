<?php
include('../../db_connect.php'); 
include('../../Model/Site.php'); 

$siteModel = new Site($pdo);


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete') {
    $idToDelete = $_POST['id'] ?? null;

    if ($idToDelete) {
        $siteModel->deleteSite($idToDelete); 
        header('Location: admin.php'); 
        exit;
    } else {
        die('ID du site non spécifié pour la suppression.');
    }
}


$sites = $siteModel->getAllSites();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Admin - Gestion des Sites</title>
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
a {
    text-decoration: none;
    color: #007bff; /* Bleu pour les liens */
    font-weight: bold;
    padding: 5px 10px;
    border-radius: 5px;
    transition: background-color 0.3s ease;
}

a:hover {
    background-color: #0056b3; /* Bleu plus sombre au survol */
    color: white;
}

/* Boutons pour édition et suppression */
a[href*="add"] {
    background-color: #5cb85c; /* Vert */
    color: white;
}
    </style>
</head>
<body>
<?php include 'sidebar.php';?>

    <div class="main-content">
    <div class="main-header">
    <h1>Liste des Sites</h1>
    </div>
    <div class="main-section" id="content">
    <nav>
        <ul>
            <li><a href="add.php">Ajouter</a></li>
        </ul>
    </nav>
    <div class="container">
    <table>
        <tr>
            <th>Titre</th>
            <th>Image</th>
            <th>Description</th>
            <th>Actions</th>
        </tr>
        <?php foreach ($sites as $site): ?>
        <tr>
            <td><?php echo htmlspecialchars($site['title']); ?></td>
            <td><img src="../../uploads/<?php echo htmlspecialchars($site['image']); ?>" alt="<?php echo htmlspecialchars($site['title']); ?>" width="100"></td>
            <td><?php echo htmlspecialchars($site['description']); ?></td>
            <td>
                
                <form action="edit.php" method="get">
                    <input type="hidden" name="id" value="<?= htmlspecialchars($site['id']); ?>">
                    <button type="submit">Modifier</button>
                </form>
                
                
                <form action="admin.php" method="post" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce site ?');">
                    <input type="hidden" name="id" value="<?php echo htmlspecialchars($site['id']); ?>">
                    <input type="hidden" name="action" value="delete">
                    <button type="submit">Supprimer</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
    </div>
    <?php
include('../../db_connect.php'); 
include('../../Model/Categories.php'); 

$categoriesModel = new Categories($pdo);
$categories = $categoriesModel->getAllCategories();
?>


<div class="main-header">
<h1>Liste des Catégories</h1>
 </div>
<nav>
        <ul>
            <li><a href="add_category.php">Ajouter</a></li>
        </ul>
</nav>

<table>
    <tr>
        <th>Nom</th>
        <th>Actions</th>
    </tr>
    <?php foreach ($categories as $category): ?>
    <tr>
        <td><?php echo htmlspecialchars($category['name']); ?></td>
        <td>
            <form action="../../controller/CategoriesController.php" method="post" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette catégorie ?');">
                <input type="hidden" name="id" value="<?php echo htmlspecialchars($category['id']); ?>">
                <input type="hidden" name="action" value="delete">
                <button type="submit">Supprimer</button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
</div>
</body>
</html>