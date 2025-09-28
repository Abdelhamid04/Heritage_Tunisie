<?php
include "../../../modele/produit.php";
include "../../../Controller/produitc.php";
include_once "../../../config.php";



    if (
        !empty($_POST["np"])&&!empty($_POST["ur"])&&!empty($_POST["desc"])  && !empty($_POST["pr"]) && !empty($_POST["t"])

    ) {

        $productC = new produitc();
        $productC->ajouter($_POST["np"],$_POST["ur"],$_POST["t"],$_POST["pr"],$_POST["desc"]) ;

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
<div class="main-section" id="content">
    <form onsubmit="return verifierChamps()" method="post" action="">
        <label for="">Product name:</label>
        <input type="text" id="np"name="np"><br>
        <label for="">url</label>
        <input type="text" id=url name="ur"><br>
        <label for="">type:</label>
        <input type="text" name="t"id ="t"><br>
        <label for="">Price:</label>
        <input type="number" name="pr"id="pr"><br>
        <label for="">description</label>
        <input type="text" name="desc" id ="desc">
        <input type="submit" value="save">

    </form>
</div>
    <script src="verifier.js"></script>
</body>


</html>