<?php
require_once '../config/database.php';
session_start();

// Vérifier si l'utilisateur est connecté et a le rôle 'admin'
if (!isset($_SESSION['id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../public/index.php");
    die;
}

// Fonction pour ajouter un créneau de réservation
function addCreneaux($date, $heure_debut, $heure_fin)
{
    global $pdo;

    // Insérer un nouveau créneau dans la table creneaux
    $query = "INSERT INTO creneaux (date, heure_debut, heure_fin) VALUES (:date, :heure_debut, :heure_fin)";
    $prepareQuery = $pdo->prepare($query);
    $prepareQuery->bindParam(':date', $date);
    $prepareQuery->bindParam(':heure_debut', $heure_debut);
    $prepareQuery->bindParam(':heure_fin', $heure_fin);

    return $prepareQuery->execute(); // Retourne true si l'insertion réussit, sinon false
}

// Vérifier si le formulaire d'ajout de créneau a été soumis
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $date = $_POST['date'];
    $heure_debut = $_POST['heure_debut'];
    $heure_fin = $_POST['heure_fin'];

    // Ajouter le créneau de réservation
    if (addCreneau($date, $heure_debut, $heure_fin)) {
        echo "Créneau ajouté avec succès.";
    } else {
        echo "Erreur lors de l'ajout du créneau.";
    }
}
?>