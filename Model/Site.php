<?php
class Site {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function getAllSites($categoryId = null) {
    if ($categoryId) {
        $sql = "SELECT * FROM sites WHERE category_id = :category_id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['category_id' => $categoryId]);
    } else {
        $sql = "SELECT * FROM sites";
        $stmt = $this->pdo->query($sql);
    }
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

    public function addSite($title, $image, $description, $category_id, $google_street_view_link) {
        $sql = "INSERT INTO sites (title, image, description, category_id, google_street_view_link) VALUES (:title, :image, :description, :category_id, :google_street_view_link)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':title', $title);
        $stmt->bindParam(':image', $image);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':category_id', $category_id);
        $stmt->bindParam(':google_street_view_link', $google_street_view_link); 
        return $stmt->execute();
    }

    public function updateSite($id, $title, $image, $description, $category_id, $google_street_view_link) {
        $sql = "UPDATE sites SET title = :title, image = :image, description = :description, category_id = :category_id, google_street_view_link = :google_street_view_link WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':title', $title);
        $stmt->bindParam(':image', $image);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':category_id', $category_id);
        $stmt->bindParam(':google_street_view_link', $google_street_view_link); 
        return $stmt->execute();
    }

    public function deleteSite($id) {
        $sql = "DELETE FROM sites WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }

    public function getSiteById($id) {
        $sql = "SELECT * FROM sites WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>