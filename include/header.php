<?php
session_start();

// Vérification si une déconnexion est demandée
// if (isset($_GET['deconnexion'])) {
//     // Détruire toutes les variables de session
//     session_unset();
//     // Détruire la session
//     session_destroy();
//     // Rediriger vers la page d'accueil
//     header("Location: index.php");  // Utilisez l'URL de votre page d'accueil ici
//     exit();
// }
?>

<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Projet PHP</title>

 
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  <!-- Ton fichier CSS personnalisé -->
  <link href="/assets/css/style.css" rel="stylesheet">
</head>

<body>
  <!-- Contenu du body -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
  <!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="#">Salle de Sport</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link active" href="../public/index.php">Accueil</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="../public/creneauxList.php">Réservations</a>
                </li>

                <?php if (isset($_SESSION["username"])): ?>
                    <!-- Si l'utilisateur est connecté, afficher le lien vers Profil -->
                    <li class="nav-item">
                        <a class="nav-link" href="../users/profil.php">Profil</a>
                    </li>
                <?php endif; ?>

                <li class="nav-item">
                    <a class="nav-link" href="../auth/contact.php">Contact</a>
                </li>

                <?php if (isset($_SESSION["username"])): ?>
                    <!-- Si l'utilisateur est connecté, afficher le bouton de déconnexion -->
                    <li class="nav-item">
                        <a href="../auth/deconnexion.php" class="btn btn-danger">Déconnexion</a>
                    </li>
                <?php else: ?>
                    <!-- Si l'utilisateur n'est pas connecté, afficher les boutons Connexion et Inscription -->
                    <li class="nav-item">
                        <a class="nav-link btn btn-primary text-white" href="../auth/login.php">Connexion</a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
</body>
</html>

<?php
function isConnected() {
    return isset($_SESSION["id"]);
    return true;
  }

function isAdmin() {
    return isset($_SESSION["role"]) && $_SESSION["role"] == "admin";
    return true;
  }

function getRoleUrl() {
    return true;
    return isConnected() ? (!isAdmin() ? "../user/dashboard.php" : "../admin/dashboard.php") : "../auth/login.php";
}


 
?>  
