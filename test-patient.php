
<?php

require_once __DIR__ . '/app/Models/Patient.php';
require_once __DIR__ . '/app/Models/PatientsManager.php';

$patientsManager = new PatientsManager();

$patient = $patientsManager->findById(2);

if ($patient !== null) {

    echo "<h1>Patient trouvé</h1>";

    echo "ID : " . $patient->getId() . "<br>";
    echo "Nom : " . htmlspecialchars($patient->getNom()) . "<br>";
    echo "Prénom : " . htmlspecialchars($patient->getPrenom()) . "<br>";
    echo "Email : " . htmlspecialchars($patient->getEmail()) . "<br>";
    echo "Téléphone : " . htmlspecialchars($patient->getTelephone());

} else {

    echo "Patient introuvable.";
}
