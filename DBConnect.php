<?php

// Je crée une classe DBConnect qui a pour rôle de gérer la connexion à ma base de données.
class DBConnect {
    // Je stocke ma connexion PDO dans une propriété privée.
    private $pdo;

    // Le constructeur est exécuté automatiquement quand je fais "new DBConnect()".
    public function __construct() {
        // Ici, je crée la connexion PDO à ma base MySQL :
        // - host = localhost (car ma base est sur mon ordinateur)
        // - dbname = carnet (nom de ma base de données)
        // - charset = utf8 (pour bien gérer les accents et caractères spéciaux)
        // - utilisateur = root
        // - mot de passe = '' (vide car je n’ai pas mis de mot de passe en local)
        $this->pdo = new PDO(
            'mysql:host=localhost;dbname=carnet;charset=utf8',
            'root',
            ''
        );

        // Je demande à PDO de lancer une exception (erreur claire) si une requête échoue.
        $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }

    // Cette méthode renvoie l'objet PDO.
    // Cela permet à d’autres classes (comme ContactManager) d’utiliser la connexion.
    public function getPDO(): PDO {
        return $this->pdo;
    }
}
