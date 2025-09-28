<?php include 'sidebar.php';?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Heritage Tunisie Admin Dashboard</title>
  <link rel="stylesheet" href="index.css">
</head>

<body>
<script src="verifier.js"></script>
<div class="main-content">
    <div class="main-header">
    <h1>List Purchases</h1>
    </div>
  <div class="main-section" id="content">
    
    <table border>
        <tr>
            <th>Procuct name</th>                              
            <th>Url</th>
            <th>Type</th>
            <th>Prix</th>
            <th>Description</th>
            <th>Actions</th>
            <form action="produit.php" method="post">
              <input type="hidden" name="ajouter">
              
                <button type="submit"style="width: 100px;height:50px; color: black;">
                  ajouter
                </button>
              
            </form>
            <?php
  include_once "../../Model/Produit.php";
  include_once "../../Controller/Produitc.php";
include_once "../../config.php";

$productC = new produitc();


if(isset($_POST['ajouter'])){
  ?>
    <form action="produit.php" method="post">
      <input type="hidden" name="save">
      <input type="text" name="np" placeholder="nom produit" id="np">
      <input type="text" name="ur" placeholder="url" id="url">
      <input type="text" name="t" placeholder="type" id="t">
      <input type="text" name="pr" placeholder="prix" id="pr">
      <input type="text" name="desc" placeholder="description" id="desc">
      <input type="submit" value="save" onclick="return verifierChamps2('')">
    </form>
  
  
  <?php
}
else{

if(isset($_POST['save'])){
  $productC->ajouter($_POST['np'], $_POST['ur'], $_POST['t'], $_POST['pr'], $_POST['desc']);
  //header()
}

else if(isset($_POST['modify'])) {
    $prod = new produit($_POST['name'], $_POST['url'], $_POST['type'], $_POST['prix'], $_POST['description']);
    $prod = $productC->update($prod, $_POST['id']);
    
}else if(isset($_POST['delete'])){
    $productC->supprimer($_POST['id']);

}}


$list = $productC->getAllProduits();

?>

          <?php foreach ($list as $produit) {
        ?> <tr>
            <form action="produit.php" method="post">
                <input type="hidden" name="modify">
                <input type="hidden" name="id" value="<?= $produit['nom_produit'] ?>  ">
                <td><input style="width: 100px;height:50px; color: black;"onblur="if(verifierChamps2('<?= $produit['nom_produit'] ?>')){this.form.submit()}" id="np<?= $produit['nom_produit'] ?>" type="text" name="name" value="<?= $produit['nom_produit'] ?>"></td>
                <td><input style="width: 100px;height:50px; color: black;" onblur="if(verifierChamps2('<?= $produit['nom_produit'] ?>')){this.form.submit()}" id="url<?= $produit['nom_produit'] ?>" type="text" name="url" value="<?= $produit['url'] ?>"></td>
                <td><input style="width: 100px;height:50px; color: black;"onblur="if(verifierChamps2('<?= $produit['nom_produit'] ?>')){this.form.submit()}" id="t<?= $produit['nom_produit'] ?>" type="text" name="type" value="<?= $produit['type'] ?>"></td>
                <td><input style="width: 100px;height:50px; color: black;"onblur="if(verifierChamps2('<?= $produit['nom_produit'] ?>')){this.form.submit()}" id="pr<?= $produit['nom_produit'] ?>" type="text" name="prix" value="<?= $produit['prix'] ?>"></td>
                <td><input style="width: 100px;height:50px; color: black;"onblur="if(verifierChamps2('<?= $produit['nom_produit'] ?>')){this.form.submit()}" id="desc<?= $produit['nom_produit'] ?>" type="text" name="description" value="<?= $produit['description'] ?>"></td>
            </form>

            <form action="produit.php" method="post">
                <input type="hidden" name="delete">
                <input type="hidden" name="id" value="<?= $produit['nom_produit'] ?>">
                <td>
                    
                    <button type=""style="width: 100px;height:50px; color: black;">Delete</button>
                </td>
            </form>
            </tr>
        <?php
        }
        ?>
        </tr>
    </table>
    </div>
    <footer class="footer">
      © 2024 Heritage Tunisie. Preserving Tunisia's Legacy.
    </footer>
</div>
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
.footer {
  text-align: center;
  padding: 10px;
  background-color: #121212; /* Footer matches sidebar and content */
  color: #fff;
  border-radius: 8px;
}
</style>
</body>
</html>