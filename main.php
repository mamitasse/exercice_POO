<?php
// J'importe ma classe Command qui contient toutes les commandes possibles.
require_once 'Command.php';

// Je crée un objet Command qui va exécuter les actions demandées par l'utilisateur.
$command = new Command();

// Je lance une boucle infinie pour que le programme reste actif tant que l'utilisateur ne quitte pas.
while (true) {
    // J'attends que l'utilisateur entre une commande dans le terminal.
    $line = readline("Entrez votre commande : ");
    
    // Si l'utilisateur tape "quit", je sors de la boucle et j'arrête le programme.
    if ($line === 'quit') {
        echo "Au revoir !\n";
        break;

    // Si l'utilisateur tape "list", j'appelle la méthode list() de ma classe Command
    // pour afficher la liste des contacts.
    } elseif ($line === 'list') {
        $command->list();

    // Si l'utilisateur tape "help", j'affiche la liste des commandes disponibles.
    } elseif ($line === 'help') {
        $command->help();

    // Si l'utilisateur tape "detail X" (où X est un nombre),
    // j'extrais cet id grâce à une regex et j'appelle detail($id).
    } elseif (preg_match('/^detail (\d+)$/', $line, $matches)) {
        $command->detail((int)$matches[1]);

    // Si l'utilisateur tape "create nom, email, téléphone",
    // j'extrais les trois infos avec une regex puis j'appelle create().
    } elseif (preg_match('/^create (.+), (.+), (.+)$/', $line, $matches)) {
        $command->create(trim($matches[1]), trim($matches[2]), trim($matches[3]));

    // Si l'utilisateur tape "delete X" (où X est un nombre),
    // j'extrais cet id et j'appelle delete($id).
    } elseif (preg_match('/^delete (\d+)$/', $line, $matches)) {
        $command->delete((int)$matches[1]);

    // Si aucune commande ne correspond, j'affiche un message d'erreur.
    } else {
        echo "Commande inconnue. Tapez 'help' pour voir la liste des commandes.\n";
    }
}
