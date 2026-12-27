<?php
require_once __DIR__ . '/config/db.php';
$erreurs = [];
if ($_SERVER['REQUEST_METHOD'] ===  'POST' && isset($_POST['ajouter_client'])) {
    $telephone = trim($_POST['telephone'] ?? '');
    $ref_carnet = trim($_POST['ref_carnet'] ?? '');
    $nom = trim($_POST['nom'] ??  '');
    $prenom = trim($_POST['prenom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $ville = trim($_POST['ville'] ?? '');
    $date_permis = $_POST['date_permis'] ?? '';  
    $source = trim($_POST['source'] ?? '');
    $remarque = trim($_POST['remarque'] ?? '');
    if (strlen($nom) <2 || strlen($nom) > 40) {
        $erreurs[] = "Le nom doit contenir entre 2 et 40 caractères.";
    }
    if (strlen($prenom) < 2 || strlen($prenom) > 40) {
        $erreurs[] = "Le prénom doit contenir entre 2 et 40 caractères.";
    }
    if (!preg_match('/^06[0-9]{8}$/',$telephone)) {
        $erreurs[] = "Le téléphone doit contenir 10 chiffres et commencer par 06.";
    }
    if ($ref_carnet === '') {
        $erreurs[] = "La référence du carnet est obligatoire.";
    }
    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = "L'adresse email n'est pas valide.";
    }
    if (count($erreurs)  === 0) {
        try {
            $sql = "INSERT INTO clients (telephone, ref_carnet, nom, prenom, email, ville, date_permis, source, remarque)
                    VALUES (:telephone, :ref_carnet, :nom, :prenom, :email, :ville, :date_permis, :source, :remarque)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':telephone' => $telephone,
                ':ref_carnet' => $ref_carnet,
                ':nom' => $nom,
                ':prenom' => $prenom,
                ':email' => $email,
                ':ville' => $ville,
                ':date_permis' => $date_permis !== '' ? $date_permis : null,
                ':source' => $source,
                ':remarque' => $remarque
            ]);
            redirect('index.php');
        }
        catch (PDOException $e) {
            $erreurs[] = "Impossible d'ajouter ce client. Vérifiez les informations.";
        }
    }
}
try {
    $sql = "SELECT * FROM clients";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $clients = $stmt->fetchAll();
}
catch (PDOException $e) {
    die("Une erreur est survenue.");
}
?>