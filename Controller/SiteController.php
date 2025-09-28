<?php
include('../db_connect.php');
include('../Model/Site.php');

$siteModel = new Site($pdo);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'add':
                $title = $_POST['title'];
                $description = $_POST['description'];
                $image = $_FILES['image']['name'];
                $category_id = $_POST['category_id']; 
                move_uploaded_file($_FILES['image']['tmp_name'], "../uploads/" . $image);
                $google_street_view_link = $_POST['google_street_view_link'];

                $siteModel->addSite($title, $image, $description, $category_id, $google_street_view_link);
                header('Location: ../view/BackOffice/admin.php');
                break;
            case 'delete':
                $id = $_POST['id'];
                $siteModel->deleteSite($id);
                header('Location: ../view/BackOffice/admin.php');
                break;
        
            case 'update':
                $id = $_POST['id'];
                $title = $_POST['title'];
                $description = $_POST['description'];
                
                if (!empty($_FILES['image']['name'])) {
                    $image = $_FILES['image']['name'];
                        move_uploaded_file($_FILES['image']['tmp_name'], "../uploads/" . $image);
                } else {
                        $site = $siteModel->getSiteById($id);
                        $image = $site['image'];
                    }
                
                 $category_id = $_POST['category_id']; 
                 $google_street_view_link = $_POST['google_street_view_link'];

                 $siteModel->updateSite($id, $title, $image, $description, $category_id, $google_street_view_link);
                 header('Location: ../view/BackOffice/admin.php'); 
                break;
        }
    }
}
?>