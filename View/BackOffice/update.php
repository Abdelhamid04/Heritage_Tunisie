<?php
include "../../../modele/Produit.php";
include "../../../Controller/Produitc.php";
include_once "../../../config.php";






if($_SERVER['REQUEST_METHOD'] == "POST") {
    if($_POST['submit'] == "Show"){
        ?>

            <form id="product" action="update.php" method="POST">
                <input type="hidden" name="id" value="<?php echo $_POST['nom'] ?>">
                
                    <label for="name">Product Name:</label>
                    <input class="form-control form-control-user" type="text" id="name" name="name" value="<?php echo $_POST['nom'] ?>"><br>
                    
                    <label for="prix">Price:</label>
                    <input class="form-control form-control-user" type="text" id="prix" name="prix" value="<?php echo $_POST['prix'] ?>"><br>
                    
                    <label for="type">Category:</label>
                    <input class="form-control form-control-user" type="text" id="type" name="type" value="<?php echo $_POST['type'] ?>"><br>
                    
                    <label for="desc">Description:</label>
                    <input class="form-control form-control-user" type="text" id="desc" name="desc" value="<?php echo $_POST['description'] ?>"><br>
                    
                    <label for="url">URL:</label>
                    <input class="form-control form-control-user" type="text" id="url" name="url" value="<?php echo $_POST['url'] ?>"><br>
                    
                    <input type="submit" name="submit" value="Save">
            </form>
            

        <?php

    }else if($_POST['submit'] == "Save"){
        $prod = new produit($_POST['name'], $_POST['url'], $_POST['type'], $_POST['prix'], $_POST['desc']);
        
        $pc = new produitc();
        $prod = $pc->update($prod, $_POST['id']);
        
        header("Location: ../index/index.php");

    }

}
?>