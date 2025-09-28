<?php

class Partenaire
{
    private $id;
    private $nom;
    private $email;
    private $description;

    public function __construct($id, $nom, $email, $description) {
        $this->id = $id;
        $this->nom = $nom;
        $this->email = $email;
        $this->description = $description;
    }

    /**
     * Get the value of nom
     */ 
    public function getNom()
    {
        return $this->nom;
    }

    /**
     * Set the value of nom
     *
     * @return self
     */ 
    public function setNom($nom)
    {
        $this->nom = $nom;

        return $this;
    }

    /**
     * Get the value of email
     */ 
    public function getEmail()
    {
        return $this->email;
    }

    /**
     * Set the value of email
     *
     * @return self
     */ 
    public function setEmail($email)
    {
        $this->email = $email;

        return $this;
    }

    /**
     * Get the value of description
     */ 
    public function getDescription()
    {
        return $this->description;
    }

    /**
     * Set the value of description
     *
     * @return self
     */ 
    public function setDescription($description)
    {
        $this->description = $description;

        return $this;
    }
}

?>
