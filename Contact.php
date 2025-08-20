<?php

// Je crée une classe Contact qui représente un contact de mon carnet d'adresses.
class Contact {
    // Je définis les propriétés d'un contact.
    // id : identifiant unique du contact (peut être nul si pas encore en base).
    // name : nom du contact.
    // email : email du contact.
    // phoneNumber : numéro de téléphone du contact.
    private ?int $id;
    private ?string $name;
    private ?string $email;
    private ?string $phoneNumber;

    // Je crée un constructeur pour initialiser mon contact
    // à partir des informations reçues (id, nom, email, téléphone).
    public function __construct($id, $name, $email, $phoneNumber) {
        $this->id = $id;
        $this->name = $name;
        $this->email = $email;
        $this->phoneNumber = $phoneNumber;
    }

    // J'ajoute une méthode toString() qui me permet d'afficher facilement
    // les informations du contact sous forme de texte.
    public function toString(): string {
        return "{$this->id}, {$this->name}, {$this->email}, {$this->phoneNumber}";
    }
}
