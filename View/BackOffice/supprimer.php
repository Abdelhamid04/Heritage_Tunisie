<?php
include_once "../../../modele/commande.php";
include_once "../../../controller/commandeC.php";
include_once "../../../controller/produitc.php";
include_once "../../../config.php";


$commandeC = new commandeC();


if(isset($_POST['delete'])) {
    $commandeC->supprimer($_POST['delete']);
}

header("Location: ../index/index.php");

?>
