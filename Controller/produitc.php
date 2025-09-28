<?php
//include_once '../../../config.php';

class produitc{

    public function getAllProduits() {
        $query = "SELECT * FROM produit1";
        $conn = config::getConnexion();
        try{
            $stmt = $conn->query($query);
            return $stmt->fetchAll(PDO::FETCH_ASSOC); 

        }catch(Exception $e){
            die("Error" . $e->getMessage());
        }
    }

    

    public function ajouter($np,$ur,$t,$pr,$desc){
        $sql = "INSERT INTO produit1(nom_produit, url, type, prix, description) VALUES (:np, :ur, :t, :pr, :desc)";
        $conn = config::getConnexion();
        try{
            $stmt = $conn->prepare($sql);

            $stmt->execute([
                'np' => $np,
                'ur' => $ur,
                't' => $t,
                'pr' => $pr,
                'desc' => $desc
            ]);

        }catch(Exception $e){
            die("Error: " . $e->getMessage());
        }
        
    }
    
    public function supprimer($np){
        $sql = "DELETE FROM produit1 WHERE nom_produit= :np";
        $conn = config::getConnexion();
        try{
            $stmt = $conn->prepare($sql);

            $stmt->execute([
                'np' => $np
            ]);

        }catch(Exception $e){
            die("Error: " . $e->getMessage());
        }
    }

    function update($prod, $oldname) {
        $sql = "UPDATE produit1 SET nom_produit = :np, prix = :prix, url = :url, type = :type, description = :description WHERE nom_produit = :on";
        
        $db = config::getConnexion();
        try{
            $query = $db->prepare($sql);
            $query->execute([
                'prix' => $prod->getPrix(),
                'url' => $prod->getUrl(),
                'type' => $prod->getType(),
                'description' => $prod->getDescription(),
                'np' => $prod->getNom(),
                'on' => $oldname,
            ]);

        }catch(Exception $e){
            die("Error: " . $e->getMessage());
        }
    }
        
                
    public function getProductById($np) {
        $query = "SELECT * FROM produit1 WHERE nom_produit = :np";
                 
        $conn = config::getConnexion();
        try{
            $stmt = $conn->prepare($query);

            $stmt->execute([
                'np' => $np
            ]);

                     
            return $stmt->fetch();
                     

        }catch(Exception $e){
            die("Error " . $e->getMessage());
        }
                 
    }
             
}
            
?>