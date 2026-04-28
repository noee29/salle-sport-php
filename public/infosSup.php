<?php
include_once '../include/header.php';
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Informations Supplémentaires</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .section-title {
            font-size: 2rem;
            margin-bottom: 20px;
        }
        .card {
            margin-bottom: 20px;
        }
    </style>
</head>
<body>

<!-- Header Navigation -->
<?php include_once '../include/header.php'; ?>

<div class="container mt-5">
    <h2 class="text-center mb-4">Bienvenue à notre Salle de Sport !</h2>
    
    <!-- Section sur les services -->
    <div class="card">
        <div class="card-header section-title">
            Nos Services
        </div>
        <div class="card-body">
            <p>Nous proposons une large gamme de services pour vous accompagner dans votre parcours de remise en forme :</p>
            <ul>
                <li>Entraînements personnalisés avec des coachs professionnels.</li>
                <li>Accès à une salle de musculation entièrement équipée.</li>
                <li>Cours collectifs de yoga, pilates, et HIIT.</li>
                <li>Suivi nutritionnel et plans d'entraînement personnalisés.</li>
            </ul>
        </div>
    </div>

    <!-- Section sur les horaires -->
    <div class="card">
        <div class="card-header section-title">
            Horaires d'Ouverture
        </div>
        <div class="card-body">
            <p>Voici nos horaires d'ouverture :</p>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Jour</th>
                        <th>Heures d'ouverture</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Lundi - Vendredi</td>
                        <td>06:00 - 22:00</td>
                    </tr>
                    <tr>
                        <td>Samedi</td>
                        <td>08:00 - 20:00</td>
                    </tr>
                    <tr>
                        <td>Dimanche</td>
                        <td>09:00 - 18:00</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Section sur les équipements -->
    <div class="card">
        <div class="card-header section-title">
            Nos Équipements
        </div>
        <div class="card-body">
            <p>Nous disposons d'une gamme d'équipements modernes pour répondre à vos besoins :</p>
            <ul>
                <li>Vélo d'appartement et vélos elliptiques.</li>
                <li>Haltères et équipements de musculation libre.</li>
                <li>Machines de cardio-training et appareils de résistance.</li>
                <li>Rameurs et machines à abdominaux.</li>
                <li>Salle de stretching et d'entraînement fonctionnel.</li>
            </ul>
        </div>
    </div>

    <!-- Section sur les conditions d'inscription -->
    <div class="card">
        <div class="card-header section-title">
            Conditions d'Inscription
        </div>
        <div class="card-body">
            <p>Pour devenir membre de notre salle de sport, vous devez :</p>
            <ul>
                <li>Remplir le formulaire d'inscription disponible sur notre site.</li>
                <li>Choisir un abonnement adapté à vos besoins (mensuel, annuel, etc.).</li>
            </ul>
        </div>
    </div>

    <!-- Section de contact -->
    <div class="card">
        <div class="card-header section-title">
            Contactez-Nous
        </div>
        <div class="card-body">
            <p>Si vous avez des questions ou besoin de plus d'informations, vous pouvez nous contacter :</p>
            <ul>
                <li><strong>Email :</strong> contact@salledeport.com</li>
                <li><strong>Téléphone :</strong> 01 23 45 67 89</li>
                <li><strong>Adresse :</strong> 123 Rue du Sport, Paris, 75000</li>
            </ul>
        </div>
    </div>
</div>

<?php include_once '../include/footer.php'; ?>

</body>
</html>
