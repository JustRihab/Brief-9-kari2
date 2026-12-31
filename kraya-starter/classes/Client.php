<?php  
class Client {
    public string $nom; 
    public string $prenom; 
    public string $telephone;
    public function __construct(string $nom, string $prenom, string $telephone){
        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->telephone = $telephone;
    }
    public function nomComplet() {
        return $this->prenom . ' ' . $this->nom;
    }
}
