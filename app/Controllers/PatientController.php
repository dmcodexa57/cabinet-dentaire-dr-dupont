
<?php

require_once __DIR__ . '/../Models/Patient.php';
require_once __DIR__ . '/../Models/PatientsManager.php';
require_once __DIR__ . '/../Helpers/auth.php';

class PatientController
{
    // Afficher la liste des patients
    public function index(): void
    {
        protegerRole('admin');

        $patientsManager = new PatientsManager();

        $patients = $patientsManager->findAll();

        require_once __DIR__ . '/../Views/patients/index.php';
    }
}
