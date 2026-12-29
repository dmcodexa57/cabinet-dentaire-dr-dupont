
<?php

require_once __DIR__ . '/../../config/Database.php';
require_once __DIR__ . '/Utilisateur.php';

class UtilisateursManager
{
    private PDO $connexion;

    public function __construct()
    {
        $database = new Database();
        $this->connexion = $database->getConnection();
    }

    public function findByEmail(string $email): ?Utilisateur
    {
        $sql = "SELECT * FROM utilisateurs WHERE email = :email";

        $stmt = $this->connexion->prepare($sql);
        $stmt->execute([
            ':email' => $email
        ]);

        $donnees = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$donnees) {
            return null;
        }

        return new Utilisateur(
            (int) $donnees['id'],
            $donnees['nom'],
            $donnees['email'],
            $donnees['mot_de_passe_hash'],
            $donnees['role']
        );
    }
}
