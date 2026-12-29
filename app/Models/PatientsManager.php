
<?php

require_once __DIR__ . '/../../config/Database.php';
require_once __DIR__ . '/Patient.php';

class PatientsManager
{
    private PDO $connexion;

    // Constructeur
    public function __construct()
    {
        $database = new Database();
        $this->connexion = $database->getConnection();
    }

    // Récupérer tous les patients
    public function findAll(): array
    {
        $sql = "SELECT * FROM patients ORDER BY nom ASC";

        $stmt = $this->connexion->prepare($sql);
        $stmt->execute();

        $patients = [];

        while ($donnees = $stmt->fetch(PDO::FETCH_ASSOC)) {

            $patients[] = new Patient(
                (int) $donnees['id'],
                $donnees['nom'],
                $donnees['prenom'],
                $donnees['email'],
                $donnees['telephone']
            );
        }

        return $patients;
    }

    // Rechercher un patient par son identifiant
    public function findById(int $id): ?Patient
    {
        $sql = "SELECT * FROM patients WHERE id = :id";

        $stmt = $this->connexion->prepare($sql);

        $stmt->execute([
            ':id' => $id
        ]);

        $donnees = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$donnees) {
            return null;
        }

        return new Patient(
            (int) $donnees['id'],
            $donnees['nom'],
            $donnees['prenom'],
            $donnees['email'],
            $donnees['telephone']
        );
    }

    // Ajouter un patient
    public function create(Patient $patient): bool
    {
        $sql = "INSERT INTO patients (nom, prenom, email, telephone)
                VALUES (:nom, :prenom, :email, :telephone)";

        $stmt = $this->connexion->prepare($sql);

        return $stmt->execute([
            ':nom' => $patient->getNom(),
            ':prenom' => $patient->getPrenom(),
            ':email' => $patient->getEmail(),
            ':telephone' => $patient->getTelephone()
        ]);
    }

    // Modifier un patient
    public function update(Patient $patient): bool
    {
        $sql = "UPDATE patients
                SET nom = :nom,
                    prenom = :prenom,
                    email = :email,
                    telephone = :telephone
                WHERE id = :id";

        $stmt = $this->connexion->prepare($sql);

        return $stmt->execute([
            ':id' => $patient->getId(),
            ':nom' => $patient->getNom(),
            ':prenom' => $patient->getPrenom(),
            ':email' => $patient->getEmail(),
            ':telephone' => $patient->getTelephone()
        ]);
    }

    // Supprimer un patient
    public function delete(Patient $patient): bool
    {
        $sql = "DELETE FROM patients WHERE id = :id";

        $stmt = $this->connexion->prepare($sql);

        return $stmt->execute([
            ':id' => $patient->getId()
        ]);
    }
}
