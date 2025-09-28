<?php
include ('../../../controller/produitc.php');
include_once "../../../config.php";

$productC = new produitc();



if(isset($_POST['delete'])) {
    $productC->supprimer($_POST['delete']);
}


$list = $productC->getAllProduits();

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
            <th>prix</th>
            <th>description</th>
        </tr>
        <?php
        foreach ($list as $produit) {
        ?> <tr>
                <td><?= $produit['nom_produit']; ?></td>
                <td><?= $produit['url']; ?></td>
                <td><?= $produit['type']; ?></td>
                <td><?= $produit['prix']; ?></td>
                <td><?= $produit['description']; ?></td>
                <td>
                    <form action="afficher_liste.php" method="post">
                        <button type="submit" name="delete" value="<?php echo $produit['nom_produit'] ?>">delete</button>
                    </form>
                    
                    <form action="update.php" method="post">
                        <input type="hidden" name="nom" value="<?php echo $produit['nom_produit']; ?>">
                        <input type="hidden" name="url" value="<?php echo $produit['url']; ?>">
                        <input type="hidden" name="type" value="<?php echo $produit['type']; ?>">
                        <input type="hidden" name="prix" value="<?php echo $produit['prix']; ?>">
                        <input type="hidden" name="description" value="<?php echo $produit['description']; ?>">

                        <button type="submit" name="submit" value="Show">modify</button>
                    </form>
                </td>
            </tr>
        <?php
        }
        ?>
    </table>
</body>

</html>