<?php
require './connexion.php';

// Autoriser les requêtes CORS
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET,PUT,POST, DELETE,OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

// Vérifier la méthode de requête
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    // Répondre aux requêtes de prévol
    $apiData = file_get_contents('php://input');
    $postData = json_decode($apiData, true);
    http_response_code(200);
    exit();
}

// Vérifiez si les données sont envoyées via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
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
}

// Fermer la connexion
mysqli_close($conn);
echo"testing";
?>