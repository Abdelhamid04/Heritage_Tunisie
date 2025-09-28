<?php
class Registration
{
    private $id;
    private $event_id;
    private $name;
    private $email;
    private $phone;

    public function __construct($id, $event_id, $name, $email, $phone)
    {
        $this->id = $id;
        $this->event_id = $event_id;
        $this->name = $name;
        $this->email = $email;
        $this->phone = $phone;
    }

    // Getters and setters for the class properties
    public function getEventId()
    {
        return $this->event_id;
    }

    public function getName()
    {
        return $this->name;
    }

    public function getEmail()
    {
        return $this->email;
    }

    public function getPhone()
    {
        return $this->phone;
    }
}
?>
