<?php
include '../../../controller/commandeC.php';
include_once '../../../config.php';

$commandeC = new commandeC();


if(isset($_POST['delete'])) {
    $commandeC->supprimer($_POST['delete']);
}



$commande = $commandeC->getAllCommandes();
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
            <th>date_commande</th>
            <th>nom_client</th>
          
        </tr>
        <?php
        foreach ($commande as $com) {
        ?> <tr>
                <td><?= $com['nom_produit']; ?></td>
                <td><?= $com['date_commande']; ?></td>
                <td><?= $com['nom_client']; ?></td>

                <td>
                    <form action="afficher commande.php" method="post">
                        <button name="delete" value="<?php echo $com['num_commande'] ?>" type="submit">supprimer</button>
                    </form>

                    
                    <form action="updatec.php" method="post">
                        
                        <input type="hidden" name="num_commande" value="<?php echo $com['num_commande'] ?>">
                        <input type="hidden" name="nom_produit" value="<?php echo $com['nom_produit'] ?>">
                        <input type="hidden" name="date_commande" value="<?php echo $com['date_commande'] ?>">
                        <input type="hidden" name="nom_client" value="<?php echo $com['nom_client'] ?>">

                        <button type="submit" name="submit" value="Show">
                            modifier
                        </button>
                    </form>
                </td>
        <?php
        }
        ?>
    </table>
</body>

</html>