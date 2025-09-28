<?php
include_once(__DIR__ . '/../config.php');

//require "../config.php";

class PartenaireController
{
    // select all partner list
    public function partenaireList()
    {
        $sql = "SELECT * FROM partenaire";
        $conn = config::getConnexion();

        try {
            $liste = $conn->query($sql);
            return $liste;
        } catch (Exception $e) {
            die('Erreur: ' . $e->getMessage());
        }
    }

    // select one partner by id
    function getPartenaireById($id)
    {
        $sql = "SELECT * FROM partenaire WHERE id = :id";
        $db = config::getConnexion();

        try {
            $query = $db->prepare($sql);
            $query->execute(['id' => $id]);

            $partenaire = $query->fetch();
            return $partenaire;
        } catch (Exception $e) {
            die('Error: ' . $e->getMessage());
        }
    }

    // add new partner
    public function addPartenaire($partenaire)
    {
        $sql = "INSERT INTO partenaire (id, nom, email, description)
                VALUES (NULL, :nom, :email, :description)";
        $conn = config::getConnexion();

        try {
            $query = $conn->prepare($sql);
            $query->execute([
                'nom' => $partenaire->getNom(),
                'email' => $partenaire->getEmail(),
                'description' => $partenaire->getDescription(),
            ]);
            echo "Partenaire inserted successfully";
        } catch (Exception $e) {
            die('Erreur: ' . $e->getMessage());
        }
    }

    // update partner
    function updatePartenaire($partenaire, $id)
    {
        $db = config::getConnexion();

        $query = $db->prepare(
            'UPDATE partenaire SET 
                nom = :nom,
                email = :email,
                description = :description
            WHERE id = :id'
        );
        try {
            $query->execute([
                'id' => $id,
                'nom' => $partenaire->getNom(),
                'email' => $partenaire->getEmail(),
                'description' => $partenaire->getDescription(),
            ]);

            echo $query->rowCount() . " records UPDATED successfully <br>";
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
        }
    }

    // delete one partner by id
    public function deletePartenaire($id)
    {
        $sql = "DELETE FROM partenaire WHERE id = :id";
        $conn = config::getConnexion();
        $req = $conn->prepare($sql);
        $req->bindValue(':id', $id);

        try {
            $req->execute();
        } catch (Exception $e) {
            die('Erreur: ' . $e->getMessage());
        }
    }
}
?>
