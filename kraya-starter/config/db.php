<?php
$host = "localhost";
$port = 3306;
$dbname = "kari";
$username = "root";
$password = "";

try {
    $pdo = new PDO(
        "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );

} catch (PDOException $e) {
    die("Erreur de connexion à la base de données.");
}

function redirect($page) {
    header("Location: " . $page);
    exit;
}

function e($value) {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}