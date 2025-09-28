<?php
include "../../../modele/commande.php";
include_once '../../../config.php';
include "../../../Controller/commandeC.php";

if($_SERVER['REQUEST_METHOD'] == "POST"){
        $c = new Commande(0, $_POST["np1"],$_POST["nc"],$_POST["dc"]);
        $commandeC = new commandeC();
        $commandeC->ajouter($c);

    }
    
?>

<!DOCTYPE html>

<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <form  method="post" action="ajouterc.php">
        <label for="">nom_produit</label>
        <input type="text" id="np1"name="np1"><br>

        <label for="">nom_client</label>
        <input type="text" id=nc name="nc"><br>
        
        <label for="">date_commande</label>
        <input type="number" name="dc" id="dc"><br>
        
        <input type="submit" value="save">

    </form>
  
</body>


</html>