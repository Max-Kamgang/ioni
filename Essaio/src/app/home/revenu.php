<?php
require './database.php';

// Autoriser les requêtes CORS
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

// Vérifier la méthode de requête
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    // Répondre aux requêtes de prévol
    http_response_code(200);
    exit();
}

// Récupérer les données POST
$Nom = mysqli_real_escape_string($conn, $_POST['Nom']);
$Montant = mysqli_real_escape_string($conn, $_POST['Montant']);
$Description = mysqli_real_escape_string($conn, $_POST['Description']);
$Frequence = mysqli_real_escape_string($conn, $_POST['Frequence']);

// Créer la requête SQL
$sql = "INSERT INTO revenu (Nom, Montant, Description, Frequence) VALUES ('$Nom', '$Montant', '$Description', '$Frequence')";

// Exécuter la requête
if (mysqli_query($conn, $sql)) {
    echo "Revenus insérés avec succès";
} else {
    echo "Erreur : " . mysqli_error($conn);
}

// Fermer la connexion
mysqli_close($conn);
?>