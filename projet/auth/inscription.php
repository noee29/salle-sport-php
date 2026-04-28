<?php
require_once '../include/header.php';
require_once "../config/database.php";


// Vérification de la soumission du formulaire
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    // Récupérer les valeurs du formulaire
    $nom = $_POST["nom"];
    $prenom = $_POST["prenom"];
    $date_naissance = $_POST["date_naissance"];
    $adresse = $_POST["adresse"];
    $telephone = $_POST["telephone"];
    $email = $_POST["email"];
    $password = $_POST["password"];

    // Hash du mot de passe
    $encryptedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Préparer la requête SQL d'insertion
    $query = "INSERT INTO utilisateurs (nom, prenom, date_naissance, adresse, telephone, email, password) 
              VALUES (:nom, :prenom, :date_naissance, :adresse, :telephone, :email, :password)";
    
    // Préparer la requête avec les paramètres
    $prepareQuery = $pdo->prepare($query);
    $prepareQuery->bindParam(":nom", $nom);
    $prepareQuery->bindParam(":prenom", $prenom);
    $prepareQuery->bindParam(":date_naissance", $date_naissance);
    $prepareQuery->bindParam(":adresse", $adresse);
    $prepareQuery->bindParam(":telephone", $telephone);
    $prepareQuery->bindParam(":email", $email);
    $prepareQuery->bindParam(":password", $encryptedPassword);

    // Vérification de l'exécution de la requête
    if ($prepareQuery->execute()) {
        // Message de succès et redirection vers la page de connexion
        $_SESSION['message'] = "Inscription réussie, veuillez vous connecter.";
        header("Location: ../auth/login.php");
        exit(); 
    } else {
        // Message d'erreur si l'insertion échoue
        $_SESSION['error'] = "Une erreur est survenue, veuillez réessayer.";
    }
}
?>

<div class="container">
    <div class="w-50 mx-auto mt-5">
        <h2 class="text-center">Création d'un espace membre</h2>
        <form action="inscription.php" method="post">
            <div class="form-group">
                <label for="nom">Nom</label>
                <input type="text" class="form-control" name="nom" id="nom" required placeholder="Entrez votre nom">
            </div>
            <div class="form-group">
                <label for="prenom">Prénom</label>
                <input type="text" class="form-control" name="prenom" id="prenom" required placeholder="Entrez votre prénom">
            </div>
            <div class="form-group">
                <label for="date_naissance">Date de naissance</label>
                <input type="date" class="form-control" name="date_naissance" id="date_naissance" required>
            </div>
            <div class="form-group">
                <label for="adresse">Adresse</label>
                <input type="text" class="form-control" name="adresse" id="adresse" required placeholder="Entrez votre adresse">
            </div>
            <div class="form-group">
                <label for="telephone">Numéro de téléphone</label>
                <input type="tel" class="form-control" name="telephone" id="telephone" required placeholder="Entrez votre numéro de téléphone" maxlength="15">
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" class="form-control" name="email" id="email" required placeholder="Entrez votre email">
            </div>
            <div class="form-group">
                <label for="password">Mot de passe</label>
                <input type="password" class="form-control" name="password" id="password" required placeholder="Mot de passe">
            </div>
            <button type="submit" class="btn btn-primary mt-3">S'inscrire</button>
        </form>

        <!-- Afficher un message de succès ou d'erreur si nécessaire -->
        <?php
        if (isset($_SESSION['message'])) {
            echo '<div class="alert alert-success mt-3">' . $_SESSION['message'] . '</div>';
            unset($_SESSION['message']); 
        }
        if (isset($_SESSION['error'])) {
            echo '<div class="alert alert-danger mt-3">' . $_SESSION['error'] . '</div>';
            unset($_SESSION['error']); 
        }
        ?>
    </div>
</div>
</body>
</html>
