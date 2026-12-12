
<?php

class Patient
{
    // Attributs
    private int $id;
    private string $nom;
    private string $prenom;
    private string $email;
    private string $telephone;

    // Constructeur
    public function __construct(
        int $id,
        string $nom,
        string $prenom,
        string $email,
        string $telephone
    ) {
        $this->id = $id;
        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->email = $email;
        $this->telephone = $telephone;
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
}
