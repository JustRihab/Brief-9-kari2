<?php
require_once __DIR__ . '/config/db.php';
$erreurs_vehicules = [];
$dialog_vehicule = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['modifier_vehicule'])) {
    $id = trim($_POST['id'] ?? '');
    $immatriculation = trim($_POST['immatriculation'] ?? '');
    $marque = trim($_POST['marque'] ?? '');
    $modele = trim($_POST['modele'] ?? '');
    $annee = trim($_POST['annee'] ?? '');
    $carburant = trim($_POST['carburant'] ?? '');
    $couleur = trim($_POST['couleur'] ?? '');
    $prix_jour_centimes = trim($_POST['prix_jour_centimes'] ?? '');
    $kilometrage = trim($_POST['kilometrage'] ?? '');
    if ($immatriculation === '' || $marque === '' || $modele === '') {
        $erreurs_vehicules[] = "Veuillez remplir les champs obligatoires.";
    }
    if (!ctype_digit($annee) || (int)$annee < 1900) {
        $erreurs_vehicules[] = "L'année est invalide.";
    }
    if (!ctype_digit($prix_jour_centimes) || (int)$prix_jour_centimes < 20000 || (int)$prix_jour_centimes > 80000) {
        $erreurs_vehicules[] = "Le prix par jour doit être entre 20000 et 80000 centimes.";
    }
    if (!ctype_digit($kilometrage)) {
        $erreurs_vehicules[] = "Le kilométrage doit être un nombre positif.";
    }
    if (empty($erreurs_vehicules)) {
        try {
            $sql = "UPDATE vehicules SET
                        immatriculation = :immatriculation,
                        marque = :marque,
                        modele = :modele,
                        annee = :annee,
                        carburant = :carburant,
                        couleur = :couleur,
                        prix_jour_centimes = :prix_jour_centimes,
                        kilometrage = :kilometrage
                    WHERE id = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':immatriculation' => $immatriculation,
                ':marque' => $marque,
                ':modele' => $modele,
                ':annee' => $annee,
                ':carburant' => $carburant !== '' ? $carburant : null,
                ':couleur' => $couleur !== '' ? $couleur : null,
                ':prix_jour_centimes' => (int) $prix_jour_centimes,
                ':kilometrage' => $kilometrage,
                ':id' => $id
            ]);
            redirect('index.php');
        } catch (PDOException $e) {
            $erreurs_vehicules[] = "Impossible de modifier ce véhicule. Vérifiez les informations.";
        }
    }
    if (!empty($erreurs_vehicules)) {
        $dialog_vehicule = $id;
    }
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ajouter_vehicule'])) {
    $immatriculation = trim($_POST['immatriculation'] ?? '');
    $marque = trim($_POST['marque'] ?? '');
    $modele = trim($_POST['modele'] ?? '');
    $annee = trim($_POST['annee'] ?? '');
    $carburant = trim($_POST['carburant'] ?? '');
    $couleur = trim($_POST['couleur'] ?? '');
    $prix_jour_centimes = trim($_POST['prix_jour_centimes'] ?? '');
    $kilometrage = trim($_POST['kilometrage'] ?? '');
    if ($immatriculation === '' || $marque === '' || $modele === '') {
        $erreurs_vehicules[] = "Veuillez remplir les champs obligatoires.";
    }
    if (!ctype_digit($annee) || (int)$annee < 1900) {
        $erreurs_vehicules[] = "L'année est invalide.";
    }
    if (!ctype_digit($prix_jour_centimes) || (int)$prix_jour_centimes < 20000 || (int)$prix_jour_centimes > 80000) {
        $erreurs_vehicules[] = "Le prix par jour doit être entre 20000 et 80000 centimes.";
    }
    if (!ctype_digit($kilometrage)) {
        $erreurs_vehicules[] = "Le kilométrage doit être un nombre positif.";
    }
    if (empty($erreurs_vehicules)) {
        try {
            $sql = "INSERT INTO vehicules
                    (immatriculation, marque, modele, annee, carburant, couleur, prix_jour_centimes, kilometrage)
                    VALUES
                    (:immatriculation, :marque, :modele, :annee, :carburant, :couleur, :prix_jour_centimes, :kilometrage)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':immatriculation' => $immatriculation,
                ':marque' => $marque,
                ':modele' => $modele,
                ':annee' => $annee,
                ':carburant' => $carburant !== '' ? $carburant : null,
                ':couleur' => $couleur !== '' ? $couleur : null,
                ':prix_jour_centimes' => (int) $prix_jour_centimes,
                ':kilometrage' => $kilometrage
            ]);
            redirect('index.php');
        } catch (PDOException $e) {
            $erreurs_vehicules[] = "Impossible d'ajouter ce véhicule. Vérifiez l'immatriculation.";
        }
    }
    if (!empty($erreurs_vehicules)) {
        $dialog_vehicule = 'ajouter';
    }
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['supprimer_vehicule'])) {
    $id = trim($_POST['id'] ?? '');
    try {
        $sql = "DELETE FROM vehicules WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':id' => $id
        ]);
        redirect('index.php');
    } catch (PDOException $e) {
        $erreurs_vehicules[] = "Impossible de supprimer ce véhicule. Il peut être lié à une réservation ou à un entretien.";
    }
}
$sql = "SELECT * FROM vehicules ORDER BY id DESC";
$stmt = $pdo->query($sql);
$vehicules = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>