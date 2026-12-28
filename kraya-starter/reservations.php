<?php
require_once __DIR__ . '/config/db.php';
$erreurs_reservations = [];
$dialog_reservation = '';
$statuts = [
    'en_attente',
    'confirmee',
    'en_cours',
    'terminee',
    'annulee'
];
// MODIFIER UNE RESERVATION
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['modifier_reservation'])) {
    $ref = trim($_POST['ref'] ?? '');
    $telephone_client = trim($_POST['telephone_client'] ?? '');
    $immatriculation = trim($_POST['immatriculation'] ?? '');
    $date_debut = trim($_POST['date_debut'] ?? '');
    $date_fin = trim($_POST['date_fin'] ?? '');
    $prix_jour_centimes = trim($_POST['prix_jour_centimes'] ?? '');
    $caution_centimes = trim($_POST['caution_centimes'] ?? '');
    $statut = trim($_POST['statut'] ?? '');
    $note = trim($_POST['note'] ?? '');
    if ($ref === '' || $telephone_client === '' || $immatriculation === '') {
        $erreurs_reservations[] = "Veuillez remplir les champs obligatoires.";
    }
    if ($date_debut === '' || $date_fin === '') {
        $erreurs_reservations[] = "Veuillez choisir les deux dates.";
    } elseif ($date_fin < $date_debut) {
        $erreurs_reservations[] = "La date de fin doit être après la date de début.";
    }
    if (!ctype_digit($prix_jour_centimes) || (int)$prix_jour_centimes < 20000 || (int)$prix_jour_centimes > 80000) {
        $erreurs_reservations[] = "Le prix par jour doit être entre 20000 et 80000 centimes.";
    }
    if (!ctype_digit($caution_centimes) || (int)$caution_centimes > 500000) {
        $erreurs_reservations[] = "La caution doit être entre 0 et 500000 centimes.";
    }
    if (!in_array($statut, $statuts, true)) {
        $erreurs_reservations[] = "Le statut choisi est invalide.";
    }
    if (empty($erreurs_reservations)) {
        try {
            // Vérifier si le véhicule est déjà réservé pendant cette période
            if ($statut !== 'annulee') {
                $sql = "SELECT COUNT(*) FROM reservations
                        WHERE immatriculation = :immatriculation
                        AND statut != 'annulee'
                        AND ref != :ref
                        AND date_debut <= :date_fin
                        AND date_fin >= :date_debut";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    ':immatriculation' => $immatriculation,
                    ':ref' => $ref,
                    ':date_fin' => $date_fin,
                    ':date_debut' => $date_debut
                ]);
                if ($stmt->fetchColumn() > 0) {
                    $erreurs_reservations[] = "Ce véhicule est déjà réservé pendant cette période.";
                }
            }
            if (empty($erreurs_reservations)) {
                $sql = "UPDATE reservations SET
                            telephone_client = :telephone_client,
                            immatriculation = :immatriculation,
                            date_debut = :date_debut,
                            date_fin = :date_fin,
                            prix_jour_centimes = :prix_jour_centimes,
                            caution_centimes = :caution_centimes,
                            statut = :statut,
                            note = :note
                        WHERE ref = :ref";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    ':telephone_client' => $telephone_client,
                    ':immatriculation' => $immatriculation,
                    ':date_debut' => $date_debut,
                    ':date_fin' => $date_fin,
                    ':prix_jour_centimes' => (int)$prix_jour_centimes,
                    ':caution_centimes' => (int)$caution_centimes,
                    ':statut' => $statut,
                    ':note' => $note !== '' ? $note : null,
                    ':ref' => $ref
                ]);
                redirect('index.php');
            }
        } catch (PDOException $e) { 
            $erreurs_reservations[] = "Impossible de modifier cette réservation. Vérifiez les informations.";
        }
    }
    if (!empty($erreurs_reservations)) {
        $dialog_reservation = $ref;
    }
}
// AJOUTER UNE RESERVATION
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ajouter_reservation'])) {
    $ref = trim($_POST['ref'] ?? '');
    $telephone_client = trim($_POST['telephone_client'] ?? '');
    $immatriculation = trim($_POST['immatriculation'] ?? '');
    $date_debut = trim($_POST['date_debut'] ?? '');
    $date_fin = trim($_POST['date_fin'] ?? '');
    $prix_jour_centimes = trim($_POST['prix_jour_centimes'] ?? '');
    $caution_centimes = trim($_POST['caution_centimes'] ?? '');
    $statut = trim($_POST['statut'] ?? 'en_attente');
    $note = trim($_POST['note'] ?? '');
    if ($ref === '' || $telephone_client === '' || $immatriculation === '') {
        $erreurs_reservations[] = "Veuillez remplir les champs obligatoires.";
    }
    if ($date_debut === '' || $date_fin === '') {
        $erreurs_reservations[] = "Veuillez choisir les deux dates.";
    } elseif ($date_fin < $date_debut) {
        $erreurs_reservations[] = "La date de fin doit être après la date de début.";
    }
    if (!ctype_digit($prix_jour_centimes) || (int)$prix_jour_centimes < 20000 || (int)$prix_jour_centimes > 80000) {
        $erreurs_reservations[] = "Le prix par jour doit être entre 20000 et 80000 centimes.";
    }
    if (!ctype_digit($caution_centimes) || (int)$caution_centimes > 500000) {
        $erreurs_reservations[] = "La caution doit être entre 0 et 500000 centimes.";
    }
    if (!in_array($statut, $statuts, true)) {
        $erreurs_reservations[] = "Le statut choisi est invalide.";
    }
    if (empty($erreurs_reservations)) {
        try {
            // Vérifier si le véhicule est déjà réservé pendant cette période
            if ($statut !== 'annulee') {
                $sql = "SELECT COUNT(*) FROM reservations
                        WHERE immatriculation = :immatriculation
                        AND statut != 'annulee'
                        AND date_debut <= :date_fin
                        AND date_fin >= :date_debut";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    ':immatriculation' => $immatriculation,
                    ':date_fin' => $date_fin,
                    ':date_debut' => $date_debut
                ]);
                if ($stmt->fetchColumn() > 0) {
                    $erreurs_reservations[] = "Ce véhicule est déjà réservé pendant cette période.";
                }
            }
            if (empty($erreurs_reservations)) {
                $sql = "INSERT INTO reservations
                        (ref, telephone_client, immatriculation, date_debut, date_fin,
                        prix_jour_centimes, caution_centimes, statut, note)
                        VALUES
                        (:ref, :telephone_client, :immatriculation, :date_debut, :date_fin,
                        :prix_jour_centimes, :caution_centimes, :statut, :note)";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    ':ref' => $ref,
                    ':telephone_client' => $telephone_client,
                    ':immatriculation' => $immatriculation,
                    ':date_debut' => $date_debut,
                    ':date_fin' => $date_fin,
                    ':prix_jour_centimes' => (int)$prix_jour_centimes,
                    ':caution_centimes' => (int)$caution_centimes,
                    ':statut' => $statut,
                    ':note' => $note !== '' ? $note : null
                ]);
                redirect('index.php');
            }
        } catch (PDOException $e) {
            $erreurs_reservations[] = "Impossible d'ajouter cette réservation. Vérifiez la référence, le client et le véhicule.";
        }
    }
    if (!empty($erreurs_reservations)) {
        $dialog_reservation = 'ajouter';
    }
}
// SUPPRIMER UNE RESERVATION
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['supprimer_reservation'])) {
    $ref = trim($_POST['ref'] ?? '');
    try {
        $sql = "DELETE FROM reservations WHERE ref = :ref";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':ref' => $ref
        ]);
        redirect('index.php');
    } catch (PDOException $e) {
        $erreurs_reservations[] = "Impossible de supprimer cette réservation.";
    }
}
// RECUPERER LES RESERVATIONS
$sql = "SELECT reservations.*,
               clients.nom,
               clients.prenom,
               vehicules.marque,
               vehicules.modele
        FROM reservations
        INNER JOIN clients
            ON reservations.telephone_client = clients.telephone
        INNER JOIN vehicules
            ON reservations.immatriculation = vehicules.immatriculation
        ORDER BY reservations.id DESC";
$stmt = $pdo->query($sql);
$reservations = $stmt->fetchAll(PDO::FETCH_ASSOC);
// RECUPERER LES CLIENTS POUR LE FORMULAIRE
$sql = "SELECT telephone, nom, prenom FROM clients ORDER BY nom";
$stmt = $pdo->query($sql);
$clients_reservation = $stmt->fetchAll(PDO::FETCH_ASSOC);
// RECUPERER LES VEHICULES POUR LE FORMULAIRE
$sql = "SELECT immatriculation, marque, modele FROM vehicules ORDER BY marque";
$stmt = $pdo->query($sql);
$vehicules_reservation = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>