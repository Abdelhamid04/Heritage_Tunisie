<?php
include('../db_connect.php');
include('../Model/Categories.php');

$categoriesModel = new Categories($pdo);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'add':
                $name = $_POST['name'];
                $categoriesModel->addCategory($name);
                header('Location: ../view/BackOffice/admin.php'); // Redirige vers la page d'administration
                break;

            case 'delete':
                $id = $_POST['id'];
                $categoriesModel->deleteCategory($id);
                header('Location: ../view/backOffice/admin.php'); // Redirige vers la page d'administration
                break;
        }
    }
}
?>