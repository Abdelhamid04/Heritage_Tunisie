<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter une Catégorie</title>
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
    <h1>Ajouter une Catégorie</h1>
    </div>
    <div class="main-section" id="content">
    <form action="../../controller/CategoriesController.php" method="post" onsubmit="return validateCategoryForm()">
        <label for="name">Nom de la catégorie :</label>
        <input type="text" id="name" name="name">
        <input type="hidden" name="action" value="add">
        <button type="submit">Ajouter</button>
    </form>
    <script>
        function validateCategoryForm() {
    // Récupérer la valeur du champ "Nom de la catégorie"
    const categoryName = document.getElementById('name').value.trim();

    // Vérifier si le champ est vide
    if (!categoryName) {
        alert("Veuillez saisir un nom pour la catégorie.");
        return false;
    }

    // Si tout est valide
    return true;
}

    </script>
</div>
</body>
</html>