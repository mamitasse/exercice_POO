<?php

class Contact {
    private ?int $id;
    private ?string $name;
    private ?string $email;
    private ?string $phoneNumber;

    public function __construct($id, $name, $email, $phoneNumber) {
        $this->id = $id;
        $this->name = $name;
        $this->email = $email;
        $this->phoneNumber = $phoneNumber;
    }

    public function toString(): string {
        return "{$this->id}, {$this->name}, {$this->email}, {$this->phoneNumber}";
    }
}
