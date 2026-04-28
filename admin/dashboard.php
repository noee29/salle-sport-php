<?php
include_once '../config/database.php';

session_start();

// Vérifier si l'utilisateur est connecté et si c'est un administrateur
if (!isset($_SESSION["is_admin"]) || $_SESSION["is_admin"] != 1) {
    header("Location: ../public/index.php");
    die;
}

// Récupérer le nombre total de membres
$sql_members = "SELECT COUNT(*) as total FROM utilisateurs";
$stmt_members = $pdo->query($sql_members);
$total_members = $stmt_members->fetch(PDO::FETCH_ASSOC)['total'];

// Récupérer le nombre total de créneaux
$sql_creneaux = "SELECT COUNT(*) as total FROM creneaux";
$stmt_creneaux = $pdo->query($sql_creneaux);
$total_creneaux = $stmt_creneaux->fetch(PDO::FETCH_ASSOC)['total'];

// Récupérer le nombre total de messages
$sql_messages = "SELECT COUNT(*) as total FROM messages";
$stmt_messages = $pdo->query($sql_messages);
$total_messages = $stmt_messages->fetch(PDO::FETCH_ASSOC)['total'];

// Récupérer les informations des membres pour les statistiques
$sql_stats = "SELECT user_id, nom, prenom, email, date_naissance, adresse, telephone, password, is_admin FROM utilisateurs";
$stmt_stats = $pdo->query($sql_stats);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-dark sticky-top bg-dark flex-md-nowrap p-0 shadow">
        <a class="navbar-brand col-md-3 col-lg-2 me-0 px-3" href="../admin/dashboard.php">Salle sport</a>
        <button class="navbar-toggler position-absolute d-md-none collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#sidebarMenu" aria-controls="sidebarMenu" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <ul class="navbar-nav px-3">
            <li class="nav-item text-nowrap">
                <a class="nav-link" href="../auth/deconnexion.php">Déconnexion</a>
            </li>
        </ul>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <nav id="sidebarMenu" class="col-md-3 col-lg-2 d-md-block bg-light sidebar collapse">
                <div class="position-sticky pt-3">
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link active" aria-current="page" href="../admin/dashboard.php">
                                <span data-feather="home"></span>
                                Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="../admin/gestion_membres.php">
                                <span data-feather="users"></span>
                                Membres
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="../admin/gestion_creneaux.php">
                                <span data-feather="calendar"></span>
                                Créneaux
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>

            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">Dashboard</h1>
                </div>

                <div class="row">
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">Nombre Total de Membres</h5>
                                <p class="card-text"><?php echo $total_members; ?></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">Nombre Total de Créneaux</h5>
                                <p class="card-text"><?php echo $total_creneaux; ?></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">Nombre Total de Messages</h5>
                                <p class="card-text"><?php echo $total_messages; ?></p>
                            </div>
                        </div>
                    </div>
                </div>

                <h2>Statistiques</h2>
                <div class="table-responsive">
                    <table class="table table-striped table-sm">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Nom</th>
                                <th>Email</th>
                                <th>Date de Naissance</th>
                                <th>Adresse</th>
                                <th>Téléphone</th>
                                <th>Admin</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            while($row = $stmt_stats->fetch(PDO::FETCH_ASSOC)) {
                                echo "<tr>";
                                echo "<td>" . $row["user_id"] . "</td>";
                                echo "<td>" . $row["nom"] . " " . $row["prenom"] . "</td>";
                                echo "<td>" . $row["email"] . "</td>";
                                echo "<td>" . $row["date_naissance"] . "</td>";
                                echo "<td>" . $row["adresse"] . "</td>";
                                echo "<td>" . $row["telephone"] . "</td>";
                                echo "<td>" . ($row["is_admin"] ? "Oui" : "Non") . "</td>";
                                echo "</tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/feather-icons/dist/feather.min.js"></script>
</body>
</html>
