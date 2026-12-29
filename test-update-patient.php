
<?php

require_once __DIR__ . '/app/Models/Patient.php';
require_once __DIR__ . '/app/Models/PatientsManager.php';

$patientsManager = new PatientsManager();

// Récupérer le patient numéro 2
$patient = $patientsManager->findById(2);

if ($patient !== null) {

    // Modifier ses informations
    $patient->setNom("Durand");
    $patient->setPrenom("Sophie");
    $patient->setEmail("sophie.nouveau@test.fr");

    // Enregistrer les modifications
    $resultat = $patientsManager->update($patient);

    if ($resultat) {
        echo "Patient modifié avec succès !";
    } else {
        echo "Erreur lors de la modification.";
    }

} else {
    echo "Patient introuvable.";
}
