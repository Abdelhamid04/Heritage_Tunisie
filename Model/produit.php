<?php
class produit
{
    public string $nom_produit;
    public string $url;
    public string $type;
    public string $prix;
    public string $description;
    
    public function __construct($np, $ur, $t, $pr, $desc){
        $this->nom_produit=$np;
        $this->url=$ur;
        $this->type=$t;
        $this->prix=$pr;
        $this->description=$desc;
    }

    function getNom(){
        return $this->nom_produit;
    }

    function getUrl(){
        return $this->url;
    }

    function getType(){
        return $this->type;
    }

    function getPrix(){
        return $this->prix;
    }

    function getDescription(){
        return $this->description;
    }

   
    
}


?>