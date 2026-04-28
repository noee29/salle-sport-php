<?php

require_once("../include/header.php");
require_once '../config/database.php';

// if (!isset($_SESSION["id"])) {
//     header("Location: ../auth/login.php");
//     die;
// }

// Récupérer les créneaux réservés par l'utilisateur connecté
$query = "
 SELECT 
    creneaux.date, 
    creneaux.heure_debut, 
    creneaux.heure_fin, 
    reservations.reservations_id, 
    reservations.reservation_status
FROM creneaux 
LEFT JOIN reservations ON creneaux.creneaux_id = reservations.creneaux_id
WHERE reservations.user_id = :user_id AND reservations.reservation_status = 'à venir'";
$prepareQuery = $pdo->prepare($query);
$prepareQuery->bindParam(":user_id", $_SESSION["id"], PDO::PARAM_INT);
$prepareQuery->execute();
$result = $prepareQuery->fetchAll();
?>

<div class="container mt-5">
    <!-- Titre et Bienvenue -->
    <div class="text-center mb-4">
        <h1>Bienvenue sur votre espace de réservation de créneaux</h1>
        <p class="text-muted">Gérez vos réservations de créneaux et consultez la disponibilité.</p>
    </div>

    <!-- Section Réservations en cours -->
    <div class="card mb-4">
        <div class="card-header">
            <h3>Vos créneaux réservés</h3>
        </div>
        <div class="card-body">
            <!-- Table des réservations en cours -->
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th scope="col">Date</th>
                        <th scope="col">Heure de début</th>
                        <th scope="col">Heure de fin</th>
                        <th scope="col">Statut</th>
                        <th scope="col">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($result as $row) { ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row["date"]); ?></td>
                            <td><?php echo htmlspecialchars($row["heure_debut"]); ?></td>
                            <td><?php echo htmlspecialchars($row["heure_fin"]); ?></td>
                            <td><?php echo htmlspecialchars($row["reservation_status"]); ?></td>
                            <td>
                                <a href="editReservations.php?id=<?php echo $row["id"]; ?>" class="btn btn-warning btn-sm">Modifier</a>
                                <a href="../controllers/cancelReservation.php?id=<?php echo $row["id"]; ?>" class="btn btn-danger btn-sm">Annuler</a>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Section Réserver un nouveau créneau -->
    <div class="card mb-4">
        <div class="card-header">
            <h3>Réserver un nouveau créneau</h3>
        </div>
        <div class="card-body text-center">
            <a href="/public/creneauxList.php" class="btn btn-primary">Voir les créneaux disponibles</a>
        </div>
    </div>

    <!-- Informations utiles -->
    <div class="card">
        <div class="card-header">
            <h3>Informations utiles</h3>
        </div>
        <div class="card-body">
            <p class="text-muted">Vous pouvez réserver jusqu'à 4 créneaux par semaine. Assurez-vous de respecter les horaires pour une meilleure gestion.</p>
        </div>
    </div>
</div>

</body>
</html>
