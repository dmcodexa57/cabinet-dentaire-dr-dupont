
<?php

require_once __DIR__ . '/app/Models/Patient.php';
require_once __DIR__ . '/app/Models/PatientsManager.php';

$patientsManager = new PatientsManager();

// Récupérer le patient numéro 4
$patient = $patientsManager->findById(4);

if ($patient !== null) {

    // Supprimer le patient
    $resultat = $patientsManager->delete($patient);

    if ($resultat) {
        echo "Patient supprimé avec succès !";
    } else {
        echo "Erreur lors de la suppression.";
    }

} else {

    echo "Patient introuvable.";
}
