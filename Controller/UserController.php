<?php

include_once(__DIR__ . '/../config.php');
include(__DIR__ . '/../Model/User.php');

class UserController
{
    public function getUsers()
    {
        $sql = "SELECT * FROM users";
        $db = config::getConnexion();
        try {
            $liste = $db->query($sql);
            return $liste;
        } catch (Exception $e) {
            die('Error:' . $e->getMessage());
        }
    }

    public function getUser($id)
    {
        $sql = "SELECT * FROM users WHERE id = :id";
        $db = config::getConnexion();
        try {
            $query = $db->prepare($sql);
            $query->execute([':id' => $id]);

            $user = $query->fetch();
            return $user;
        } catch (Exception $e) {
            die('Error: ' . $e->getMessage());
        }
    }

    public function deleteUser($id)
    {
        $sql = "DELETE FROM users WHERE id = :id";
        $db = config::getConnexion();
        $req = $db->prepare($sql);
        $req->bindValue(':id', $id);

        try {
            $req->execute();
        } catch (Exception $e) {
            die('Error:' . $e->getMessage());
        }
    }

    public function addUser($user)
    {
        $sql = "INSERT INTO users VALUES (NULL, :username, :email, :password, :role, :phone, :verified, :active, :bio)";
        $db = config::getConnexion();
        try {
            $query = $db->prepare($sql);
            $query->execute([
                ':username' => $user->getUsername(),
                ':email' => $user->getEmail(),
                ':password' => $user->getPassword(),
                ':role' => $user->getRole(),
                ':phone' => $user->getPhone(),
                ':verified' => $user->getVerified()? 1 :0,
                ':active' => $user->getActive()? 1 :0,
                ':bio' => $user->getBio() // Include the bio field
            ]);
        } catch (Exception $e) {
            echo '<script>alert("Error: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . '");</script>';
        }
    }

    public function updateUser($user, $id)
    {
        try {
            $db = config::getConnexion();

            $query = $db->prepare(
                'UPDATE users SET 
                    username = :username,
                    email = :email,
                    password = :password,
                    role = :role,
                    phone = :phone,
                    verified = :verified,
                    active = :active,
                    bio = :bio
                WHERE id = :id'
            );

            $query->execute([
                'id' => $id,
                'username' => $user->getUsername(),
                'email' => $user->getEmail(),
                'password' => $user->getPassword(),
                'role' => $user->getRole(),
                'phone' => $user->getPhone(),
                'verified' => $user->getVerified(),
                'active' => $user->getActive(),
                'bio' => $user->getBio() // Include the bio field
            ]);
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
        }
    }

    public function getUserByPhone($phone)
    {
        $sql = "SELECT * FROM users WHERE phone = :phone";
        $db = config::getConnexion();
        try {
            $query = $db->prepare($sql);
            $query->execute([':phone' => $phone]);

            $user = $query->fetch();
            return $user;
        } catch (Exception $e) {
            die('Error: ' . $e->getMessage());
        }
    }

    public function verifyUser($user)
    {
        $sql = "UPDATE users SET verified = :verified WHERE id = :id";
        $db = config::getConnexion();
        try {
            $query = $db->prepare($sql);
            $query->execute([
                ':verified' => true,
                ':id' => $user['id']
            ]);
        } catch (Exception $e) {
            die('Error: ' . $e->getMessage());
        }
    }

    public function activateUser($id)
    {
        $sql = "UPDATE users SET active = :active WHERE id = :id";
        $db = config::getConnexion();
        try {
            $query = $db->prepare($sql);
            $query->execute([
                ':active' => 1,
                ':id' => $id
            ]);
        } catch (Exception $e) {
            die('Error: ' . $e->getMessage());
        }
    }

    public function deactivateUser($id)
    {
        $sql = "UPDATE users SET active = :active WHERE id = :id";
        $db = config::getConnexion();
        try {
            $query = $db->prepare($sql);
            $query->execute([
                ':active' => 0,
                ':id' => $id
            ]);
        } catch (Exception $e) {
            die('Error: ' . $e->getMessage());
        }
    }
    public function getUserByMail($email)
    {
        $sql = "SELECT * FROM users WHERE email = :email";
        $db = config::getConnexion();
        try {
            $query = $db->prepare($sql);
            $query->execute([':email' => $email]);

            $user = $query->fetch();
            return $user;
        } catch (Exception $e) {
            die('Error: ' . $e->getMessage());
        }
    }
}
?>