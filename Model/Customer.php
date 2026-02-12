<?php

class Customer
{
    private int $id;
    private string $firstName;
    private string $lastName;
    private string $email;
    private string $address;

    public function __construct(int $id, string $firstName, string $lastName, string $email, string $address)
    {
        if ($id <= 0) 
            
            throw new InvalidArgumentException("Customer id must be positive");

        if (trim($firstName) === '' || trim($lastName) === '') 

            throw new InvalidArgumentException("Customer name cannot be empty");

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) 

            throw new InvalidArgumentException("Invalid email");

        if (trim($address) === '') 
            
            throw new InvalidArgumentException("Address cannot be empty");

        $this->id = $id;
        $this->firstName = $firstName;
        $this->lastName = $lastName;
        $this->email = $email;
        $this->address = $address;
    }

    public function getId(): int { return $this->id; }
    public function getFirstName(): string { return $this->firstName; }
    public function getLastName(): string { return $this->lastName; }
    public function getEmail(): string { return $this->email; }
    public function getAddress(): string { return $this->address; }

    public function __toString(): string
    {
        return "Customer #{$this->id}: {$this->firstName} {$this->lastName} <{$this->email}>";
    }
}
