<?php

class User
{
    private ?int $id;
    private ?string $username;
    private ?string $email;
    private ?string $password;
    private ?string $role;
    private ?string $phone;
    private ?bool $verified;
    private ?bool $active;
    private ?string $bio; // New bio field

    public function __construct(
        ?int $id,
        string $username = '',
        string $email = '',
        string $password = '',
        string $role = 'user',
        string $phone = '0',
        bool $verified = false,
        bool $active = true,
        string $bio = 'empty' // Default value for bio
    ) {
        $this->id = $id;
        $this->username = $username;
        $this->email = $email;
        $this->password = $password;
        $this->role = $role;
        $this->phone = $phone;
        $this->verified = $verified;
        $this->active = $active;
        $this->bio = $bio;
    }

    // Getter for Id
    public function getId(): int
    {
        return $this->id;
    }

    // Setter for Id
    public function setId(int $id): void
    {
        $this->id = $id;
    }

    // Getter for username
    public function getUsername(): string
    {
        return $this->username;
    }

    // Setter for username
    public function setUsername(string $username): void
    {
        $this->username = $username;
    }

    // Getter for email
    public function getEmail(): string
    {
        return $this->email;
    }

    // Setter for email
    public function setEmail(string $email): void
    {
        $this->email = $email;
    }

    // Getter for password
    public function getPassword(): string
    {
        return $this->password;
    }

    // Setter for password
    public function setPassword(string $password): void
    {
        $this->password = $password;
    }

    // Getter for role
    public function getRole(): string
    {
        return $this->role;
    }

    // Setter for role
    public function setRole(string $role): void
    {
        $this->role = $role;
    }

    // Getter for phone
    public function getPhone(): string
    {
        return $this->phone;
    }

    // Setter for phone
    public function setPhone(string $phone): void
    {
        $this->phone = $phone;
    }

    // Getter for verified
    public function getVerified(): bool
    {
        return $this->verified;
    }

    // Setter for verified
    public function setVerified(bool $verified): void
    {
        $this->verified = $verified;
    }

    // Getter for active
    public function getActive(): bool
    {
        return $this->active;
    }

    // Setter for active
    public function setActive(bool $active): void
    {
        $this->active = $active;
    }

    // Getter for bio
    public function getBio(): string
    {
        return $this->bio;
    }

    // Setter for bio
    public function setBio(string $bio): void
    {
        $this->bio = $bio;
    }
}
?>
