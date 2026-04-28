<?php
include_once '../include/header.php';  

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION["user_id"])) {
    echo "Utilisateur non connecté. Redirection vers la page de connexion.";
    header("Location: ../auth/login.php");  
    exit();
}

//Différents abonnements proposés
$abonnements = [
    [
        'nom' => 'Abonnement Mensuel',
        'description' => 'Accès à la salle de sport pendant 1 mois.',
        'prix' => '30 €',
        'duree' => '1 mois'
    ],
    [
        'nom' => 'Abonnement Trimestriel',
        'description' => 'Accès à la salle de sport pendant 3 mois avec un tarif réduit.',
        'prix' => '80 €',
        'duree' => '3 mois'
    ],
    [
        'nom' => 'Abonnement Annuel',
        'description' => 'Accès illimité à la salle de sport pendant 1 an avec un tarif encore plus réduit.',
        'prix' => '250 €',
        'duree' => '12 mois'
    ]
];
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nos Abonnements</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2 class="text-center mb-4">Nos Formules d'Abonnement</h2>

        <div class="row">
            <?php foreach ($abonnements as $abonnement) : ?>
                <div class="col-md-4 mb-4">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title"><?= htmlspecialchars($abonnement['nom']); ?></h5>
                            <p class="card-text"><?= htmlspecialchars($abonnement['description']); ?></p>
                            <p><strong>Prix :</strong> <?= htmlspecialchars($abonnement['prix']); ?></p>
                            <p><strong>Durée :</strong> <?= htmlspecialchars($abonnement['duree']); ?></p>
                            <a href="remerciement.php?abonnement=<?= urlencode($abonnement['nom']); ?>" class="btn btn-primary">S'abonner</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
