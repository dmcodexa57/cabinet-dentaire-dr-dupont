<?php

require_once __DIR__ . '/config/Database.php';

$database = new Database();
$connexion = $database->getConnection();

echo "Connexion à MySQL réussie !";