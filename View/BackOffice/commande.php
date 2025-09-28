<?php include 'sidebar.php';?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Command List</title>
  <link rel="stylesheet" href="index.css">
  <link rel="stylesheet" href="stylesheet.css">
</head>

<body>
  <div class="main-content">
    <div class="main-header">
      <h1>Command List</h1>
    </div>

    <div class="main-section" id="content">


        <script src="script.js"></script>






<?php
  include_once "../../Model/commande.php";
  include_once "../../Controller/Commandec.php";
  include_once "../../Controller/Produitc.php";
include_once "../../config.php";
  

$productC = new produitc();
$prods = $productC->getAllProduits();




  $cc = new commandeC();


if(isset($_POST['ajouter'])){

    ?>
    
    <form action="commande.php" method="post">
        <input type="hidden" name="save">


        <select name="np" id="">
            <?php
                foreach($prods as $prod){
                    ?>
                    <option value="<?= $prod['nom_produit'] ?>"><?= $prod['nom_produit'] ?></option>
                    <?php
                }
            ?>
        </select>

        <input type="date" name="dt" placeholder="date" id="dc">

        <input type="text" name="nc" placeholder="nom" id="nc">
        
        <input type="submit" value="save" onclick="return verifyCmd('')">
    </form>
    
    <?php

}else{

    if(isset($_POST['save'])){
        $c = new Commande(0, $_POST['np'], $_POST['dt'], $_POST['nc']);
        $cc->ajouter($c);
    }


else if(isset($_POST['modify'])) {
    $c = new Commande($_POST['ncomm'], $_POST['np'], $_POST['dc'], $_POST['nc']);
    $cc->update($c);
    
    
}else if(isset($_POST['delete'])){
    $cc->supprimer($_POST['id']);

}


$list = $cc->getAllCommandes();

?>



<form action="commande.php" method="post">
                    <input style="width: 100px;height:50px; color: black;"type="submit" name="ajouter" value="ajouter">
                </form>

    <table border>
        <tr>
            <th>Procuct name</th>
            <th>Date</th>
            <th>Client Name</th>
            <th>Actions</th>
        </tr>
        <?php
        foreach ($list as $commande) {
        ?> <tr>
            <form action="commande.php" method="post">
                <input style="width: 100px;height:50px; color: black;"type="hidden" name="modify">
                <input style="width: 100px;height:50px; color: black;"type="hidden" name="id" value="<?= $commande['nom_produit'] ?>">
                <input style="width: 100px;height:50px; color: black;"type="hidden" name="ncomm" value="<?= $commande['num_commande'] ?>">


                <td>

                    <select style="width: 100px;height:50px; color: black;" oninput="this.form.submit()" name="np" id="">
                        <?php
                            foreach($prods as $prod){
                                ?>
                                <option <?= $prod['nom_produit'] == $commande['nom_produit'] ? 'selected' : '' ?> value="<?= $prod['nom_produit'] ?>"><?= $prod['nom_produit'] ?></option>
                                <?php
                            }
                        ?>
                    </select>

                </td>
                
                
                <td><input style="width: 100px;height:50px; color: black;"onblur="if(verifyCmd(<?= $commande['num_commande'] ?>)){this.form.submit()}" id="dc<?= $commande['num_commande'] ?>" type="text" name="dc" value="<?= $commande['date_commande'] ?>"></td>
                <td><input style="width: 200px;height:50px; color: black;"onblur="if(verifyCmd(<?= $commande['num_commande'] ?>)){this.form.submit()}" id="nc<?= $commande['num_commande'] ?>" type="text" name="nc" value="<?= $commande['nom_client'] ?>"></td>
            </form>
            
            <td>
            <form action="commande.php" method="post">

                <input type="hidden" name="delete">
                <input type="hidden" name="id" value="<?= $commande['num_commande'] ?>">

                <button type="submit"style="width: 100px;height:50px; color: black;">Delete</button>
            </form>
            
            </td>
            </tr>
        <?php
        }
        ?>
    </table>










    </div>
    <?php
include_once '../../config.php';

$conn = config::getConnexion();


$sql = "SELECT nom_produit, COUNT(*) AS total FROM commande GROUP BY nom_produit";
$stmt = $conn->query($sql);
$result = $stmt->fetchAll();  
$labels = [];
$data = [];
foreach($result as $res) {
    $labels[] = $res['nom_produit'];  
    $data[] = $res['total'];  
}


$labelsJson = json_encode($labels);
$dataJson = json_encode($data);
?>


<script>
    
    var labels = <?php echo $labelsJson; ?>;
    var data = <?php echo $dataJson; ?>;

    var mydata = {
        labels: labels, 
        datasets: [{
            label: '# of Votes',
            data: data,  
            borderWidth: 1
        }]
    };
</script>

<div style="width:400px; color:green; height:200px;">
  <canvas id="myChart"></canvas>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
  const ctx = document.getElementById('myChart');

  new Chart(ctx, {
    type: 'bar',
    data: mydata,  
    options: {
      scales: {
        y: {
          beginAtZero: true
        }
      }
    }
  });
</script>


    <footer class="footer">
      © 2024 Heritage Tunisie. Preserving Tunisia's Legacy.
    </footer>
  </div>

</body>

</html>

<?php

    }
?>