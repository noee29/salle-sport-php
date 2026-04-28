<?php
include '../config/database.php';


session_start();

// Vérifier si l'utilisateur est connecté et si c'est un administrateur
if (!isset($_SESSION["is_admin"]) || $_SESSION["is_admin"] != 1) {
    header("Location: ../public/index.php");
    die;
}

$id = $_GET['id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $date = $_POST['date'];
    $heure_debut = $_POST['heure_debut'];
    $heure_fin = $_POST['heure_fin'];
    $statut = $_POST['statut'];
    $disponible = isset($_POST['disponible']) ? 1 : 0;
    $user = $_POST['user'];

    $sql = "UPDATE creneaux SET date = :date, heure_debut = :heure_debut, heure_fin = :heure_fin, statut = :statut, disponible = :disponible, user_id = :user_id WHERE creneaux_id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':date' => $date,
        ':heure_debut' => $heure_debut,
        ':heure_fin' => $heure_fin,
        ':statut' => $statut,
        ':disponible' => $disponible,
        ':user_id' => $user_id,
        ':id' => $id
    ]);

    // Rediriger vers l'URL spécifique
    header("Location: ../admin/gestion_creneaux.php");
    exit();
}

$sql = "SELECT * FROM creneaux WHERE creneaux_id = :id";
$stmt = $pdo->prepare($sql);
$stmt->execute([':id' => $id]);
$row = $stmt->fetch(PDO::FETCH_ASSOC)

?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier un Créneau</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1>Modifier un Créneau</h1>
        <form method="post" action="edit_creneau.php?id=<?php echo $id; ?>">
            <div class="mb-3">
                <label for="date" class="form-label">Date</label>
                <input type="date" class="form-control" id="date" name="date" value="<?php echo $row['date']; ?>" required>
            </div>
            <div class="mb-3">
                <label for="heure_debut" class="form-label">Heure Début</label>
                <input type="time" class="form-control" id="heure_debut" name="heure_debut" value="<?php echo $row['heure_debut']; ?>" required>
            </div>
            <div class="mb-3">
                <label for="heure_fin" class="form-label">Heure Fin</label>
                <input type="time" class="form-control" id="heure_fin" name="heure_fin" value="<?php echo $row['heure_fin']; ?>" required>
            </div>
            <div class="mb-3">
                <label for="statut" class="form-label">Statut</label>
                <input type="text" class="form-control" id="statut" name="statut" value="<?php echo $row['statut']; ?>" required>
            </div>
            <div class="mb-3">
                <label for="disponible" class="form-label">Disponible</label>
                <input type="checkbox" class="form-check-input" id="disponible" name="disponible" <?php echo $row['disponible'] ? 'checked' : ''; ?>>
            </div>
            <div class="mb-3">
                <label for="user" class="form-label">Utilisateur</label>
                <input type="text" class="form-control" id="user" name="user" value="<?php echo $row['user_id'] ? $row['user_id'] : ''; ?>">
            </div>
            <button type="submit" class="btn btn-primary">Modifier</button>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
