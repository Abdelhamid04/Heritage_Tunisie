<?php

include_once(__DIR__ . '/../config.php');

class VerifyController
{
    // Insert a new verification code into the verify table
    public function insertCode($mail, $code)
    {
        $sql = "INSERT INTO verify (mail, code) VALUES (:mail, :code)";
        $db = config::getConnexion();
        try {
            $query = $db->prepare($sql);
            $query->execute([
                ':mail' => $mail,
                ':code' => $code
            ]);
        } catch (Exception $e) {
            die('Error: ' . $e->getMessage());
        }
    }

    // Delete a verification code from the verify table
    public function deleteCode($mail)
    {
        $sql = "DELETE FROM verify WHERE mail = :mail";
        $db = config::getConnexion();
        try {
            $query = $db->prepare($sql);
            $query->execute([':mail' => $mail]);
        } catch (Exception $e) {
            die('Error: ' . $e->getMessage());
        }
    }

    // Verify a user by checking the code
    public function verifyCode($mail, $code)
    {
        $sql = "SELECT * FROM verify WHERE mail = :mail AND code = :code";
        $db = config::getConnexion();
        try {
            $query = $db->prepare($sql);
            $query->execute([
                ':mail' => $mail,
                ':code' => $code
            ]);

            $result = $query->fetch();
            return $result !== false; // Return true if the record exists, false otherwise
        } catch (Exception $e) {
            die('Error: ' . $e->getMessage());
        }
    }
}
?>