<?php
require_once "../config/database.php";


session_start();

// Vérifier si l'utilisateur est connecté et si c'est un administrateur
if (!isset($_SESSION["is_admin"]) || $_SESSION["is_admin"] != 1) {
    header("Location: ../public/index.php");
    die;
}

// Requête pour récupérer tous les abonnements
$query = "SELECT * FROM abonnements";
$stmt = $pdo->prepare($query);
$stmt->execute();
$subscriptions = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Abonnements</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2>Gestion des Abonnements</h2>
        <table class="table table-striped table-bordered">
            <thead>
                <tr>
                    <th>Membre</th>
                    <th>Plan d'Abonnement</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($subscriptions as $subscription): ?>
                    <tr>
                        <td><?= $subscription['membre_id'] ?></td>
                        <td><?= $subscription['plan'] ?></td>
                        <td><?= $subscription['statut'] ?></td>
                        <td>
                            <a href="update_subscription.php?id=<?= $subscription['id'] ?>" class="btn btn-primary btn-sm">Modifier</a>
                            <a href="cancel_subscription.php?id=<?= $subscription['id'] ?>" class="btn btn-danger btn-sm">Annuler</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
