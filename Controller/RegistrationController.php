<?php
include_once(__DIR__ . '/../config.php');

//include "../config.php";

class RegistrationController
{
    // Add a new registration
    public function addRegistration($registration)
    {
        $sql = "INSERT INTO registration (event_id, name, email, phone) VALUES (:event_id, :name, :email, :phone)";
        $conn = config::getConnexion();

        try {
            $query = $conn->prepare($sql);
            $query->execute([
                'event_id' => $registration->getEventId(),
                'name' => $registration->getName(),
                'email' => $registration->getEmail(),
                'phone' => $registration->getPhone(),
            ]);
            echo "Registration successful.";
        } catch (Exception $e) {
            die('Error: ' . $e->getMessage());
        }
    }
}
?>
