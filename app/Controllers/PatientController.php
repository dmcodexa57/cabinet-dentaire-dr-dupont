<?php

require_once __DIR__ . '/../Models/Patient.php';
require_once __DIR__ . '/../../config/Database.php';

class PatientController
{
    private PDO $connexion;

    public function __construct()
    {
        $database = new Database();
        $this->connexion = $database->getConnection();
    }
    // Afficher la liste des patients
public function index(): void
{
    $patientModel = new Patient(
        $this->connexion,
        0,
        '',
        '',
        '',
        ''
    );

    $patients = $patientModel->findAll();

    require_once __DIR__ . '/../Views/patients/index.php';
}
}