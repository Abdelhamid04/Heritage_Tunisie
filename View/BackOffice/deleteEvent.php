<?php
include '../../Controller/EventController.php';
$eventC = new EventController();

// Retrieve the id passed in the URL using the default $_GET["id"] method
$eventC->deleteEvent($_GET["id"]);
// Once the deletion is done, redirect to the event list
header('Location:EventList.php');

?>
