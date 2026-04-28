<?php
include '../config/database.php';

session_start();

// Vérifier si l'utilisateur est connecté et si c'est un administrateur
if (!isset($_SESSION["is_admin"]) || $_SESSION["is_admin"] != 1) {
    header("Location: ../public/index.php");
    die;
}

$id = $_GET['id'];

$sql = "DELETE FROM creneaux WHERE creneaux_id = :id";
$stmt = $pdo->prepare($sql);
$stmt->execute([':id' => $id]);

header("Location: ../admin/gestion_creneaux.php");
exit();
?>
