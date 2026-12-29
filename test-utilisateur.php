
<?php

require_once __DIR__ . '/app/Models/UtilisateursManager.php';

$manager = new UtilisateursManager();

// adresse email 
$email = 'admin@cabinet-dentaire.test';

$utilisateur = $manager->findByEmail($email);

if ($utilisateur !== null) {
    echo "Utilisateur trouvé : " . htmlspecialchars($utilisateur->getNom());
    echo "<br>Email : " . htmlspecialchars($utilisateur->getEmail());
    echo "<br>Rôle : " . htmlspecialchars($utilisateur->getRole());
} else {
    echo "Aucun utilisateur trouvé.";
}
