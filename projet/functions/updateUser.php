<?php
include '../config/database.php';

function updateUser($userId, $nom, $prenom, $date_naissance, $adresse, $telephone, $email) {
    global $pdo;

    try {
        // Préparer la requête SQL pour mettre à jour l'utilisateur
        $sql = "UPDATE utilisateurs SET nom = :nom, prenom = :prenom, date_naissance = :date_naissance, adresse = :adresse, telephone = :telephone, email = :email WHERE user_id = :user_id";
        $stmt = $pdo->prepare($sql);

        // Lier les paramètres
        $stmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
        $stmt->bindParam(':nom', $nom, PDO::PARAM_STR);
        $stmt->bindParam(':prenom', $prenom, PDO::PARAM_STR);
        $stmt->bindParam(':date_naissance', $date_naissance, PDO::PARAM_STR);
        $stmt->bindParam(':adresse', $adresse, PDO::PARAM_STR);
        $stmt->bindParam(':telephone', $telephone, PDO::PARAM_STR);
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);

        // Exécuter la requête
        $stmt->execute();

        // Vérifier si la mise à jour a réussi
        if ($stmt->rowCount() > 0) {
            echo "Les informations de l'utilisateur ont été mises à jour avec succès.";
        } else {
            echo "Aucune modification n'a été effectuée.";
        }
    } catch (PDOException $e) {
        echo "Erreur lors de la mise à jour des informations de l'utilisateur : " . $e->getMessage();
    }
}

// Exemple d'utilisation de la fonction
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $userId = $_POST['user_id'];
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $date_naissance = $_POST['date_naissance'];
    $adresse = $_POST['adresse'];
    $telephone = $_POST['telephone'];
    $email = $_POST['email'];

    updateUser($userId, $nom, $prenom, $date_naissance, $adresse, $telephone, $email);
}
?>
