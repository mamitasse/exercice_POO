<?php

// J'importe la classe DBConnect qui s'occupe de la connexion à la base de données.
require_once 'DBConnect.php';
// J'importe la classe Contact qui représente un contact individuel.
require_once 'Contact.php';

// Je crée la classe ContactManager qui va gérer toutes les opérations CRUD
// (Create, Read, Update, Delete) sur mes contacts dans la base de données.
class ContactManager {
    // Je garde une propriété privée pour stocker l'objet PDO (connexion à la base).
    private $pdo;

    // Le constructeur initialise la connexion en utilisant ma classe DBConnect.
    public function __construct() {
        $db = new DBConnect();
        $this->pdo = $db->getPDO();
    }

    // Cette méthode récupère tous les contacts depuis la base.
    public function findAll(): array {
        // J'exécute une requête SQL pour sélectionner tous les enregistrements.
        $stmt = $this->pdo->query("SELECT * FROM contact");

        // Je prépare un tableau pour stocker mes objets Contact.
        $contacts = [];

        // Je parcoure chaque ligne du résultat.
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            // Pour chaque ligne, je crée un nouvel objet Contact
            // et je l'ajoute dans mon tableau.
            $contacts[] = new Contact(
                $row['id'],
                $row['name'],
                $row['email'],
                $row['phone_number']
            );
        }

        // Je retourne un tableau d'objets Contact.
        return $contacts;
    }

    // Cette méthode récupère un contact précis grâce à son id.
    public function findById($id): ?Contact {
        // Je prépare une requête SQL sécurisée avec un paramètre (id).
        $stmt = $this->pdo->prepare("SELECT * FROM contact WHERE id = ?");
        $stmt->execute([$id]);

        // Je récupère la ligne correspondante.
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        // Si j'ai trouvé un résultat, je renvoie un objet Contact.
        // Sinon, je renvoie null.
        return $row ? new Contact(
            $row['id'],
            $row['name'],
            $row['email'],
            $row['phone_number']
        ) : null;
    }

    // Cette méthode ajoute un nouveau contact dans la base.
    public function create($name, $email, $phone): void {
        // J'utilise une requête préparée pour éviter les injections SQL.
        $stmt = $this->pdo->prepare(
            "INSERT INTO contact (name, email, phone_number) VALUES (?, ?, ?)"
        );

        // J'exécute la requête en insérant les valeurs fournies.
        $stmt->execute([$name, $email, $phone]);
    }

    // Cette méthode supprime un contact grâce à son id.
    public function delete($id): void {
        // Je prépare une requête DELETE avec un paramètre (id).
        $stmt = $this->pdo->prepare("DELETE FROM contact WHERE id = ?");

        // J'exécute la requête en donnant l'id du contact à supprimer.
        $stmt->execute([$id]);
    }
}
