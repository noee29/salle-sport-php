<?php
include_once '../functions/deleteUser.php';

// if ( isset($_SESSION["is_admin"]) && $_SESSION["is_admin"] == 1) {
//     header("Location: ../auth/login.php");
//     die;
// }
// Vérifier si l'ID de l'utilisateur est passé en paramètre
if (isset($_GET['id'])) {
    $userId = $_GET['id'];
    deleteUser($userId);
} else {
    echo "ID de l'utilisateur non spécifié.";
}

// Rediriger vers la page de gestion des membres après la suppression
header("Location: gestion_membres.php");
exit();
?>
