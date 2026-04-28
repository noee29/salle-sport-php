<?php
require_once "../config/database.php";
require_once "../include/header.php"; 

//Vérifier si l'utilisateur est connecté
if (!isset($_SESSION["user_id"])) {
    header("Location: ../auth/login.php");  
    exit();  
}


// Exécutez la requête pour récupérer les créneaux disponibles
$stmt = $pdo->prepare("SELECT creneaux_id, date, heure_debut, heure_fin FROM creneaux WHERE statut = 'disponible'");
$stmt->execute();
$creneaux = $stmt->fetchAll(PDO::FETCH_ASSOC);

 ?>

<div class="container mt-5">
    <h1 class="text-center mb-4">Liste des Créneaux Disponibles</h1>

    <?php if (empty($creneaux)) : ?>
        <p class="text-center">Aucun créneau disponible pour le moment.</p>
    <?php else : ?>
        <table class="table table-striped table-bordered">
            <thead class="thead-dark">
                <tr>
                    <th>Date</th>
                    <th>Heure de Début</th>
                    <th>Heure de Fin</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($creneaux as $creneau) : ?>
                    <tr>
                        <td><?= htmlspecialchars($creneau['date']); ?></td>
                        <td><?= htmlspecialchars($creneau['heure_debut']); ?></td>
                        <td><?= htmlspecialchars($creneau['heure_fin']); ?></td>
                        <td>
                            <form action="reserver_creneau.php" method="POST">
                                <input type="hidden" name="creneaux_id" value="<?= $creneau['creneaux_id']; ?>">
                                <button type="submit" class="btn btn-success">Réserver</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
