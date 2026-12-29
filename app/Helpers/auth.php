<?php

function utilisateurConnecte(): bool
{
    return isset($_SESSION['utilisateur_id']);
}

function protegerAcces(): void
{
    if (!utilisateurConnecte()) {
        header('Location: ?url=connexion');
        exit;
    }
}

function protegerRole(string $role): void
{
    protegerAcces();

    if ($_SESSION['utilisateur_role'] !== $role) {
        http_response_code(403);
        exit('Accès interdit.');
    }
}