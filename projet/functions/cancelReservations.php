<?php
require_once "../config/database.php";
session_start();

// Vérifier si l'ID est passé dans l'URL
if (isset($_GET['id'])) {
    $bookId = $_GET['id'];
    $userId = $_SESSION['id'];
    
    // Préparer la requête de suppression pour cet utilisateur
    $query = "DELETE FROM emprunts WHERE id = :id AND utilisateur = :utilisateur";
    $stmt = $pdo->prepare($query);
    $stmt->bindParam(':id', $bookId);
    $stmt->bindParam(':utilisateur', $userId);

    // Exécuter la requête
    if ($stmt->execute()) {
        // Rediriger en fonction de la page d'origine
        switch (parse_url($_SERVER['HTTP_REFERER'], PHP_URL_PATH)) {
            case "/admin/dashboard.php":
                header("Location: ../admin/dashboard.php");
                break;
            case "/user/dashboard.php":
                header("Location: ../user/dashboard.php");
                break;
            default:
                header("Location: ../user/dashboard.php");
                break;
        }
        exit();
    } else {
        echo "Erreur : Impossible de supprimer le livre.";
    }
} else {
    echo "ID non spécifié.";
}
