
<?php

require_once __DIR__ . '/app/Models/Patient.php';
require_once __DIR__ . '/app/Models/PatientsManager.php';

$patientsManager = new PatientsManager();

// Création d'un objet Patient
$patient = new Patient(
    0,
    "Bernard",
    "Julie",
    "julie.bernard@test.fr",
    "0612345678"
);

// Ajouter le patient dans la base de données
$resultat = $patientsManager->create($patient);

if ($resultat) {

    echo "<h1>Patient ajouté avec succès !</h1>";

    echo "Nom : " . htmlspecialchars($patient->getNom()) . "<br>";
    echo "Prénom : " . htmlspecialchars($patient->getPrenom()) . "<br>";

} else {

    echo "Erreur lors de l'ajout du patient.";
}
