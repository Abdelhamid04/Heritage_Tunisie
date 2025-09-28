<?php
include "../../../modele/Produit.php";
include "../../../Controller/Produitc.php";
include_once "../../../config.php";



if($_SERVER['REQUEST_METHOD'] == "POST") {
    if(isset($_POST['delete'])) {
        $pc = new produitc();
        $pc->supprimer($_POST['delete']);
    }

    header("Location: ../index/index.php");


}
?>