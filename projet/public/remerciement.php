<?php
include_once '../include/header.php';  

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION["user_id"])) {
    echo "Utilisateur non connecté. Redirection vers la page de connexion.";
    header("Location: ../auth/login.php");  
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Remerciement</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2 class="text-center mb-4">Merci pour votre inscription !</h2>
        <div class="card">
            <div class="card-body">
                <p>Votre inscription a été effectuée avec succès. Vous pouvez maintenant profiter de votre abonnement à la salle de sport.</p>
                <p>Le paiement de votre abonnement se fera directement à la salle de sport.</p>
                <a href="index.php" class="btn btn-primary">Retour à l'accueil</a>
            </div>
        </div>
    </div>

    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
