<?php  
class Client {
    private string $nom; 
    private string $prenom; 
    private string $telephone;
    private ?string $ref_carnet;
    private ?string $email;
    private ?string $ville;
    private ?string $date_permis;
    private ?string $source;
    private ?string $remarque;
    public function __construct(string $nom, string $prenom, string $telephone, ?string $ref_carnet, ?string $email, ?string $ville, ?string $date_permis, ?string $source, ?string $remarque){
        if (strlen($nom) < 2 || strlen($nom) > 40) {
            throw new InvalidArgumentException('Le nom doit être entre 2 et 40 caractères');
        }
        if (!preg_match('/^06[0-9]{8}$/', $telephone)) {
            throw new InvalidArgumentException('Téléphone invalid.');
        }
        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->telephone = $telephone;
        $this->ref_carnet = $ref_carnet;
        $this->email = $email;
        $this->ville = $ville;
        $this->date_permis = $date_permis;
        $this->source = $source;
        $this->remarque = $remarque;
    }
    public function getNom(): string {
        return  $this->nom;
    }
    public function getPrenom(): string {
        return  $this->prenom;
    }
    public function getTelephone(): string {
        return  $this->telephone;
    }
    public function getRefCarnet(): ?string {
        return  $this->ref_carnet;
    }
    public function getEmail(): ?string {
        return  $this->email;
    }
    public function getVille(): ?string {
        return  $this->ville;
    }
    public function getDatePermis(): ?string {
        return  $this->date_permis;
    }
    public function getSource(): ?string {
        return  $this->source;
    }
    public function getRemarque(): ?string {
        return  $this->remarque;
    }
    public function nomComplet(): string {
        return $this->prenom . ' ' . $this->nom;
    }
}

