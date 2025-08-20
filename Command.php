<?php

// J'inclus mon gestionnaire de contacts qui contient les méthodes pour manipuler les données.
require_once 'ContactManager.php';

// Je crée une classe Command qui va contenir toutes les commandes possibles de mon programme.
class Command
{
    // Cette méthode affiche la liste de tous les contacts.
    public function list(): void
    {
        // Je crée un gestionnaire de contacts.
        $manager = new ContactManager();

        // Je récupère tous les contacts avec la méthode findAll().
        $contacts = $manager->findAll();

        // J'affiche un titre pour indiquer la liste.
        echo "Liste des contacts :\n";

        // Je parcours tous les contacts et j'affiche chacun grâce à sa méthode toString().
        foreach ($contacts as $contact) {
            echo $contact->toString() . "\n";
        }
    }

    // Cette méthode permet d'afficher le détail d'un contact à partir de son id.
    public function detail($id): void
    {
        // Je crée un gestionnaire de contacts.
        $manager = new ContactManager();

        // Je recherche un contact avec son id.
        $contact = $manager->findById($id);

        // Si le contact existe, je l'affiche.
        if ($contact) {
            echo $contact->toString() . "\n";
        } else {
            // Sinon, j'affiche un message d'erreur.
            echo "Contact introuvable.\n";
        }
    }

    // Cette méthode crée un nouveau contact avec les infos données.
    public function create($name, $email, $phone): void
    {
        // Je crée un gestionnaire de contacts.
        $manager = new ContactManager();

        // J'appelle la méthode create pour ajouter le contact en base.
        $manager->create($name, $email, $phone);

        // J'informe l'utilisateur que le contact a bien été créé.
        echo "Contact créé avec succès.\n";
    }

    // Cette méthode supprime un contact à partir de son id.
    public function delete($id): void
    {
        // Je crée un gestionnaire de contacts.
        $manager = new ContactManager();

        // J'appelle la méthode delete pour supprimer le contact.
        $manager->delete($id);

        // J'informe l'utilisateur que le contact a bien été supprimé.
        echo "Contact supprimé avec succès.\n";
    }

    // Cette méthode affiche l'aide avec toutes les commandes disponibles.
    public function help(): void
    {
        echo "help : affiche cette aide\n";
        echo "list : liste les contacts\n";
        echo "detail [id] : affiche un contact\n";
        echo "create [nom], [email], [téléphone] : crée un contact\n";
        echo "delete [id] : supprime un contact\n";
        echo "quit : quitte le programme\n";
    }
}
