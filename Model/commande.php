<?php
class Commande {
    public string $nom_produit;
    public string $nom_client;
    public string $date_commande;
    public int $num_commande;

    public function __construct($numC, $np, $dt, $nc) {
        $this->num_commande = $numC;
        $this->nom_produit = $np;
        $this->date_commande = $dt;
        $this->nom_client = $nc;
    }

    function getNomProduit(){
        return $this->nom_produit;
    }
    function getNomClient(){
        return $this->nom_client;
    }
    function getDate(){
        return $this->date_commande;
    }
    function getNum(){
        return $this->num_commande;
    }
    

}
?>
