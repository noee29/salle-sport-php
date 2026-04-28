<?php
require_once "../include/header.php";
require_once "../functions/getUser.php";
require_once "../config/database.php";

// Vérifier si l'utilisateur est connecté et obtenir les informations de l'utilisateur
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php"); 
    exit();
}

// Récupération des informations de l'utilisateur
$user = getUser($_SESSION["user_id"]);

// Si l'utilisateur envoie les modifications, mettre à jour le profil
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = htmlspecialchars($_POST["username"]);
    $email = htmlspecialchars($_POST["email"]);
    
    // Mise à jour du profil dans la base de données
    try {
        $query = "UPDATE utilisateurs SET nom = :username, email = :email WHERE user_id = :user_id";
        $stmt = $pdo->prepare($query);
        $stmt->bindParam(':username', $username, PDO::PARAM_STR);
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);
        $stmt->bindParam(':user_id', $_SESSION["user_id"], PDO::PARAM_INT);
        $stmt->execute();
        
        // Redirection vers la page de profil après la mise à jour
        header("Location: profil.php");
        exit();
    } catch (PDOException $e) {
        $error_message = "Erreur lors de la mise à jour du profil : " . $e->getMessage();
    }
}
?>

<div class="container mt-5">
    <h1 class="text-center mb-4">Modifier le profil</h1>

    <div class="card shadow-sm">
        <div class="card-body">
            <h2 class="card-title text-center mb-4">Modifications du profil</h2>

            <!-- Formulaire de modification du profil -->
            <form method="POST">
                <?php if (isset($error_message)): ?>
                    <div class="alert alert-danger"><?= $error_message ?></div>
                <?php endif; ?>

                <div class="mb-3">
                    <label for="username" class="form-label">Nom d'utilisateur</label>
                    <input type="text" id="username" class="form-control" name="username" value="<?= htmlspecialchars($user['nom']); ?>" required>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" id="email" class="form-control" name="email" value="<?= htmlspecialchars($user['email']); ?>" required>
                </div>

                <div class="mb-3">
                    <label for="role" class="form-label">Rôle</label>
                    <input type="text" id="role" class="form-control" value="<?= htmlspecialchars($user['is_admin'] ? 'Administrateur' : 'Utilisateur'); ?>" readonly>
                </div>

                <div class="d-grid mt-4">
                    <button type="submit" class="btn btn-primary">Mettre à jour</button>
                </div>
            </form>
        </div>
    </div>
</div>

</body>
</html>
