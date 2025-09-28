<?php
include_once(__DIR__ . '/../config.php');

//require "../config.php";

class EventController
{
    
    // Liste tous les événements
    public function eventList()
{
    // Requête SQL avec jointure pour récupérer les événements et les noms des partenaires
    $sql = "SELECT e.*, p.nom AS partenaire_name 
            FROM event e
            JOIN partenaire p ON e.partenaire = p.id";  // Jointure entre les événements et les partenaires
    $conn = config::getConnexion();

    try {
        $liste = $conn->query($sql);  // Exécuter la requête de jointure
        return $liste;  // Retourner la liste des événements avec le nom du partenaire
    } catch (Exception $e) {
        die('Erreur: ' . $e->getMessage());
    }
}


    // Sélectionne un événement par son ID
    function getEventById($id)
    {
        $sql = "SELECT * FROM event WHERE id = :id";
        $db = config::getConnexion();
        try {
            $query = $db->prepare($sql);
            $query->execute(['id' => $id]);

            $event = $query->fetch();
            return $event ? $event : null;  // Assurez-vous qu'un événement est trouvé
        } catch (Exception $e) {
            die('Erreur: ' . $e->getMessage());
        }
    }

    // Ajoute un nouvel événement
    public function addEvent($event)
    {
        $sql = "INSERT INTO event (title, date, location, price, partenaire)
        VALUES (:title, :date, :location, :price, :partenaire)";
        $conn = config::getConnexion();

        try {
            $query = $conn->prepare($sql);
            $query->execute([
                'title' => $event->getTitle(),
                'date' => $event->getDate(),
                'location' => $event->getLocation(),
                'price' => $event->getPrice(),
                'partenaire' => $event->getPartenaire()
            ]);
            echo "Événement ajouté avec succès";
        } catch (Exception $e) {
            die('Erreur: ' . $e->getMessage());
        }
    }

    // Met à jour un événement
    function updateEvent($event, $id)
    {
        $db = config::getConnexion();

        $sql = 'UPDATE event SET 
                title = :title,
                date = :date,
                location = :location,
                price = :price,
                partenaire = :partenaire
            WHERE id = :id';

        try {
            $query = $db->prepare($sql);
            $query->execute([
                'title' => $event->getTitle(),
                'date' => $event->getDate(),
                'location' => $event->getLocation(),
                'price' => $event->getPrice(),
                'partenaire' => $event->getPartenaire(),
                'id' => $id
            ]);

            echo $query->rowCount() . " enregistrements mis à jour avec succès<br>";
        } catch (PDOException $e) {
            echo "Erreur: " . $e->getMessage();
        }
    }

    // Supprime un événement par son ID
    public function deleteEvent($id)
    {
        $sql = "DELETE FROM event WHERE id = :id";
        $conn = config::getConnexion();

        $req = $conn->prepare($sql);
        $req->bindValue(':id', $id);

        try {
            $req->execute();
            echo "L'événement a été supprimé avec succès.";
        } catch (Exception $e) {
            die('Erreur: ' . $e->getMessage());
        }
    }
}
?>
