<?php
include '../config/database.php';

session_start();

// Vérifier si l'utilisateur est connecté et si c'est un administrateur
if (!isset($_SESSION["is_admin"]) || $_SESSION["is_admin"] != 1) {
    header("Location: ../public/index.php");
    die;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $date = $_POST['date'];
    $heure_debut = $_POST['heure_debut'];
    $heure_fin = $_POST['heure_fin'];
    $statut = $_POST['statut'];
    $disponible = isset($_POST['disponible']) ? 1 : 0;
    $user = $_POST['user'];

    $sql = "INSERT INTO creneaux (date, heure_debut, heure_fin, statut, disponible, user_id) VALUES (:date, :heure_debut, :heure_fin, :statut, :disponible, :user_id)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':date' => $date,
        ':heure_debut' => $heure_debut,
        ':heure_fin' => $heure_fin,
        ':statut' => $statut,
        ':disponible' => $disponible,
        ':user_id' => $user_id
    ]);

    header("Location: ../admin/gestion_creneaux.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un Créneau</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1>Ajouter un Créneau</h1>
        <form method="post" action="add_creneau.php">
            <div class="mb-3">
                <label for="date" class="form-label">Date</label>
                <input type="date" class="form-control" id="date" name="date" required>
            </div>
            <div class="mb-3">
                <label for="heure_debut" class="form-label">Heure Début</label>
                <input type="time" class="form-control" id="heure_debut" name="heure_debut" required>
            </div>
            <div class="mb-3">
                <label for="heure_fin" class="form-label">Heure Fin</label>
                <input type="time" class="form-control" id="heure_fin" name="heure_fin" required>
            </div>
            <div class="mb-3">
                <label for="statut" class="form-label">Statut</label>
                <input type="text" class="form-control" id="statut" name="statut" required>
            </div>
            <div class="mb-3">
                <label for="disponible" class="form-label">Disponible</label>
                <input type="checkbox" class="form-check-input" id="disponible" name="disponible">
            </div>
            <div class="mb-3">
                <label for="user" class="form-label">Utilisateur</label>
                <input type="text" class="form-control" id="user" name="user">
            </div>
            <button type="submit" class="btn btn-primary">Ajouter</button>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
