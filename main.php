<?php
require_once 'Command.php';

$command = new Command();

while (true) {
    $line = readline("Entrez votre commande : ");
    
    if ($line === 'quit') {
        echo "Au revoir !\n";
        break;
    } elseif ($line === 'list') {
        $command->list();
    } elseif ($line === 'help') {
        $command->help();
    } elseif (preg_match('/^detail (\d+)$/', $line, $matches)) {
        $command->detail((int)$matches[1]);
    } elseif (preg_match('/^create (.+), (.+), (.+)$/', $line, $matches)) {
        $command->create(trim($matches[1]), trim($matches[2]), trim($matches[3]));
    } elseif (preg_match('/^delete (\d+)$/', $line, $matches)) {
        $command->delete((int)$matches[1]);
    } else {
        echo "Commande inconnue. Tapez 'help' pour voir la liste des commandes.\n";
    }
}
