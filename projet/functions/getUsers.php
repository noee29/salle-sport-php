<?php
require_once '../config/database.php';
if (!isset($_SESSION['id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../public/index.php");
    die;
}

function getUsers()
{
    global $pdo;

    // Récupérer les informations de l'utilisateur depuis la table utilisateurs
    $query = "SELECT * FROM utilisateurs";
    $prepareQuery = $pdo->prepare($query);
    $prepareQuery->execute();
    $result = $prepareQuery->fetchAll();


    return $result; // Si aucun résultat n'est trouvé
}
