<?php
include_once '../config/database.php';


function deleteUser($userId) {
    global $pdo;

    try {
        // Préparer la requête SQL pour supprimer l'utilisateur
        $sql = "DELETE FROM utilisateurs WHERE user_id = :user_id";
        $stmt = $pdo->prepare($sql);

        // Lier le paramètre
        $stmt->bindParam(':user_id', $userId, PDO::PARAM_INT);

        // Exécuter la requête
        $stmt->execute();

        // Vérifier si la suppression a réussi
        if ($stmt->rowCount() > 0) {
            echo "L'utilisateur a été supprimé avec succès.";
        } else {
            echo "Aucun utilisateur trouvé avec cet ID.";
        }
    } catch (PDOException $e) {
        echo "Erreur lors de la suppression de l'utilisateur : " . $e->getMessage();
    }
}

// Exemple d'utilisation de la fonction
// if (isset($_GET['id'])) {
//     $userId = $_GET['id'];
//     deleteUser($userId);
// }
?>
