
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update commande</title>
</head>
<body>


<?php
include_once "../../../modele/commande.php";
include_once "../../../controller/commandeC.php";
include_once "../../../config.php";

include_once "../../../controller/produitc.php";




if($_SERVER['REQUEST_METHOD'] == "POST"){
    if($_POST['submit'] == "Show"){
        $pc = new produitc();
        $prods = $pc->getAllProduits();
        
        ?>
        <form id="product" action="updatec.php" method="POST">
            <input type="hidden" id="type" name="ncomm" value="<?php echo $_POST['num_commande'] ?>">


            <label for="name">nom_produit:</label>
            <select name="np" id="">

            <?php

                foreach($prods as $p){
                    ?>
                        <option <?php echo $_POST['nom_produit']==$p['nom_produit'] ? 'selected':'' ?> value="<?php echo $p['nom_produit'] ?>"> <?php echo $p['nom_produit'] ?> </option>
                    <?php
                }
            ?>

            </select>
            <br>
            
            <label for="prix">date_commande</label>
            <input class="form-control form-control-user" type="text" id="prix" name="dc" value="<?php echo $_POST['date_commande'] ?>"><br>
            
            <label for="type">nom_client</label>
            <input class="form-control form-control-user" type="text" id="type" name="nc" value="<?php echo $_POST['nom_client'] ?>"><br>
            
            <input type="submit" name="submit" value="Save">
        </form>
        
        
        <?php
    
    }else if($_POST['submit'] == "Save"){
        $c = new Commande($_POST['ncomm'], $_POST['np'], $_POST['dc'], $_POST['nc']);
        $cc = new commandeC();
        $cc->update($c);
        header("Location: ../index/index.php");

    }
        

}


?>
</body>
</html>
