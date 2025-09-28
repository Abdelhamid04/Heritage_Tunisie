<?php
//include_once '../../../config.php';

class commandeC {

    public function getAllCommandes() {
        $sql = "SELECT * FROM commande";
        $conn = config::getConnexion();
        try{
            $stmt = $conn->query($sql);
            return $stmt->fetchAll(PDO::FETCH_ASSOC); 

        }catch(Exception $e){
            die("Error: " . $e->getMessage());
        }
    }

    
    public function ajouter($cmd) {
        $sql = "INSERT INTO commande(nom_produit, nom_client, date_commande) VALUES(:np, :nc, :dc)";
        $conn = config::getConnexion();
        try{
            $stmt = $conn->prepare($sql);
            $stmt->execute([
                'np' => $cmd->getNomProduit(),
                'nc' => $cmd->getNomClient(),
                'dc' => $cmd->getDate()
            ]);
            

        }catch(Exception $e){
            die("Error: " . $e->getMessage());
        }
    }
        
    public function supprimer($nm) {
        $sql = "DELETE FROM commande WHERE num_commande = :nm";
        $conn = config::getConnexion();
        
        try{
            $stmt = $conn->prepare($sql);
            $stmt->execute([
                'nm' => $nm
            ]);

        }catch(Exception $e){
            die("Error: " . $e->getMessage());
        }
    }
    
    
    public function update($cmd) {
        $sql = "UPDATE commande SET nom_produit = :np, nom_client = :nc, date_commande = :dt WHERE num_commande = :ncomm";
        
        $conn = config::getConnexion();
        
        try{
            $stmt = $conn->prepare($sql);
            $stmt->execute([
                'np' => $cmd->getNomProduit(),
                'nc' => $cmd->getNomClient(),
                'dt' => $cmd->getDate(),
                'ncomm' => $cmd->getNum()
            ]);

            
        }catch(Exception $e){
            die("Error: " . $e->getMessage());
            
        }

    }

    public function getCommandById($nc) {
        $sql = "SELECT * FROM commande WHERE num_commande = :nc";
        $conn = config::getConnexion();
        
        
        try{
            $stmt = $conn->prepare($sql);
            $stmt->execute([
                'nc' => $nc
            ]);
            
            return $stmt->fetchAll();
            
        }catch(Exception $e){
            die("Error: " . $e->getMessage());
            
        }
            
    }
}

?>
