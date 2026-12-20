
<?php

class Patient
{
    private PDO $connexion;

    // Attributs
    private int $id;
    private string $nom;
    private string $prenom;
    private string $email;
    private string $telephone;

    // Constructeur
   public function __construct(
    PDO $connexion,
    int $id,
    string $nom,
    string $prenom,
    string $email,
    string $telephone
) {
    $this->connexion = $connexion;
    $this->id = $id;
    $this->nom = $nom;
    $this->prenom = $prenom;
    $this->email = $email;
    $this->telephone = $telephone;
}

    // Récupérer l'identifiant
    public function getId(): int
    {
        return $this->id;
    }

    // Récupérer le nom
    public function getNom(): string
    {
        return $this->nom;
    }

    // Modifier le nom
    public function setNom(string $nom): void
    {
        $this->nom = $nom;
    }

    // Récupérer le prénom
    public function getPrenom(): string
    {
        return $this->prenom;
    }
    // Modifier le prénom
public function setPrenom(string $prenom): void
{
    $this->prenom = $prenom;
}
    // Récupérer l'email
public function getEmail(): string
{
    return $this->email;
}
// Modifier l'email
public function setEmail(string $email): void
{
    $this->email = $email;
}
// Récupérer le téléphone
public function getTelephone(): string
{
    return $this->telephone;
}
// Modifier le téléphone
public function setTelephone(string $telephone): void
{
    $this->telephone = $telephone;
}
// Rechercher un patient par son identifiant
public function findById(int $id): ?array
{
    $sql = "SELECT * FROM patients WHERE id = :id";

    $stmt = $this->connexion->prepare($sql);

    $stmt->execute([
        ':id' => $id
    ]);

    $patient = $stmt->fetch(PDO::FETCH_ASSOC);

    return $patient ?: null;
}
// Récupérer tous les patients
public function findAll(): array
{
    $sql = "SELECT * FROM patients ORDER BY nom ASC";

    $stmt = $this->connexion->prepare($sql);

    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
// Ajouter un patient
public function create(): bool
{
    $sql = "INSERT INTO patients (nom, prenom, email, telephone)
            VALUES (:nom, :prenom, :email, :telephone)";

    $stmt = $this->connexion->prepare($sql);

    return $stmt->execute([
        ':nom' => $this->nom,
        ':prenom' => $this->prenom,
        ':email' => $this->email,
        ':telephone' => $this->telephone
    ]);
}
// Modifier un patient
public function update(): bool
{
    $sql = "UPDATE patients
            SET nom = :nom,
                prenom = :prenom,
                email = :email,
                telephone = :telephone
            WHERE id = :id";

    $stmt = $this->connexion->prepare($sql);

    return $stmt->execute([
        ':id' => $this->id,
        ':nom' => $this->nom,
        ':prenom' => $this->prenom,
        ':email' => $this->email,
        ':telephone' => $this->telephone
    ]);
}
// Supprimer un patient
public function delete(): bool
{
    $sql = "DELETE FROM patients WHERE id = :id";

    $stmt = $this->connexion->prepare($sql);

    return $stmt->execute([
        ':id' => $this->id
    ]);
}
}
