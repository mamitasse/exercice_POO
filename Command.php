<?php

require_once 'ContactManager.php';

class Command {

    public function list(): void {
        $manager = new ContactManager();
        $contacts = $manager->findAll();

        echo "Liste des contacts :\n";
        foreach ($contacts as $contact) {
            echo $contact->toString() . "\n";
        }
    }

    public function detail($id): void {
        $manager = new ContactManager();
        $contact = $manager->findById($id);
        if ($contact) {
            echo $contact->toString() . "\n";
        } else {
            echo "Contact introuvable.\n";
        }
    }

    public function create($name, $email, $phone): void {
        $manager = new ContactManager();
        $manager->create($name, $email, $phone);
        echo "Contact créé avec succès.\n";
    }

    public function delete($id): void {
        $manager = new ContactManager();
        $manager->delete($id);
        echo "Contact supprimé avec succès.\n";
    }

    public function help(): void {
        echo "help : affiche cette aide\n";
        echo "list : liste les contacts\n";
        echo "detail [id] : affiche un contact\n";
        echo "create [nom], [email], [téléphone] : crée un contact\n";
        echo "delete [id] : supprime un contact\n";
        echo "quit : quitte le programme\n";
    }
}
