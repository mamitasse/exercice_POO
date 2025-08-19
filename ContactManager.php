<?php

require_once 'DBConnect.php';
require_once 'Contact.php';

class ContactManager {
    private $pdo;

    public function __construct() {
        $db = new DBConnect();
        $this->pdo = $db->getPDO();
    }

    public function findAll(): array {
        $stmt = $this->pdo->query("SELECT * FROM contact");
        $contacts = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $contacts[] = new Contact($row['id'], $row['name'], $row['email'], $row['phone_number']);
        }
        return $contacts;
    }

    public function findById($id): ?Contact {
        $stmt = $this->pdo->prepare("SELECT * FROM contact WHERE id = ?");
        $stmt->execute([$id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ? new Contact($row['id'], $row['name'], $row['email'], $row['phone_number']) : null;
    }

    public function create($name, $email, $phone): void {
        $stmt = $this->pdo->prepare("INSERT INTO contact (name, email, phone_number) VALUES (?, ?, ?)");
        $stmt->execute([$name, $email, $phone]);
    }

    public function delete($id): void {
        $stmt = $this->pdo->prepare("DELETE FROM contact WHERE id = ?");
        $stmt->execute([$id]);
    }
}
