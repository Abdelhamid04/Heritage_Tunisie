<?php

include '../../../Controller/produitc.php';
include_once "../../../config.php";


$ProductC = new produitc();
if (
    (!empty($_POST["nom_produit1"]))

)
$ProductC->supprimer($_POST["nom_produit1"]);
$productC1 = new produitc();
$list = $productC1->getAllProduits();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title></title>
</head>

<body>
    
    <table border>
        <tr>
            <th>Procuct name</th>                              
            <th>url</th>
            <th>type</th>
            <td>prix</td>
            <td>description</td>
        </tr>
        <?php
        foreach ($list as $produit) {
        ?> <tr>
                <td><?= $produit['nom_produit']; ?></td>
                <td><?= $produit['url']; ?></td>
                <td><?= $produit['type']; ?></td>
                <td><?= $produit['prix']; ?></td>
                <td><?= $produit['description']; ?></td></tr>
        <?php
        }
        ?>
    </table>
</body>

</html>


<form action=""method="post">
    <label for="">product name vous voulez supprimer</label>
    <input type="text"name="nom_produit1">
    <input type="submit" name="ok">
</form>