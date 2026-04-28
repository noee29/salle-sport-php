<?php
require_once "../config/database.php";
require_once "../include/header.php";

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION["user_id"])) {
    // Rediriger l'utilisateur vers la page de connexion (dossier "auth")
    header("Location: ../auth/login.php");  
    exit();  
}

// Vérification que l'ID du créneau est présent dans la requête POST
if (isset($_POST['creneaux_id'])) {
    $creneaux_id = $_POST['creneaux_id']; 
    $user_id = $_SESSION["user_id"]; 

    // Connexion à la base de données
    try {
        $pdo = new PDO('mysql:host=localhost;dbname=salle_sport', 'root', '');  
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);  

        // Vérification que le créneau est toujours disponible
        $query = "SELECT * FROM creneaux WHERE creneaux_id = :creneau_id AND statut = 'disponible'";  // Changer "id" par "creneaux_id"
        $stmt = $pdo->prepare($query);
        
        // Liaison du paramètre avec la bonne variable
        $stmt->bindParam(':creneau_id', $creneaux_id, PDO::PARAM_INT);

        $stmt->execute();

        $creneau = $stmt->fetch();

        if ($creneau) {
            // Le créneau est disponible, donc on le réserve
            $updateQuery = "UPDATE creneaux SET statut = 'réservé', user_id = :user_id WHERE creneaux_id = :creneaux_id";  // Changer "id" par "creneaux_id"
            $updateStmt = $pdo->prepare($updateQuery);
            
            // Liaison des paramètres pour la mise à jour
            $updateStmt->bindParam(':creneaux_id', $creneaux_id, PDO::PARAM_INT);
            $updateStmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
            
            $updateStmt->execute();
            

            echo "<p class='text-success'>Réservation réussie !</p>";
        } else {
            echo "<p class='text-danger'>Ce créneau est déjà réservé ou n'existe pas.</p>";
        }
    } catch (PDOException $e) {
        // Gestion d'erreur en cas de problème avec la connexion ou les requêtes SQL
        echo "<p class='text-danger'>Erreur de connexion ou de traitement: " . $e->getMessage() . "</p>";
    }
} else {
    echo "<p class='text-danger'>Aucun créneau spécifié.</p>";
}
?>
