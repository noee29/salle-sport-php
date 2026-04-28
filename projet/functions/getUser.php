<?php
require_once '../config/database.php';

function getUser($id)
{
    global $pdo;

    // Récupérer les informations de l'utilisateur depuis la table utilisateurs
    $query = "SELECT * FROM utilisateurs WHERE user_id = :user_id";
    $prepareQuery = $pdo->prepare($query);
    $prepareQuery->bindParam(':user_id', $id);;
    $prepareQuery->execute();
    $result = $prepareQuery->fetch();
    
    return $result; // Retourne les informations de l'utilisateur
}
        