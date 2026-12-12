<?php

require_once __DIR__ . '/config/Database.php';

$database = new Database();
$connexion = $database->getConnection();

$nom = "Dr Dupont";
$email = "admin@cabinet-dentaire.test";
$motDePasse = password_hash("Test2027!", PASSWORD_DEFAULT);
$role = "admin";

$sql = "INSERT INTO utilisateurs
        (nom, email, mot_de_passe_hash, role)
        VALUES (:nom, :email, :mot_de_passe_hash, :role)";

$stmt = $connexion->prepare($sql);

$stmt->execute([
    ':nom' => $nom,
    ':email' => $email,
    ':mot_de_passe_hash' => $motDePasse,
    ':role' => $role
]);

echo "Utilisateur de test créé avec succès !";