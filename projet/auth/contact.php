<?php
require_once("../include/header.php");

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION["user_id"])) {
    header("Location: ../auth/login.php");
    exit();  
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Lien vers le CSS Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../style/styleContact.css">
    <title>Contact</title>
</head>
<body>
    <div class="container mt-5">
        <h1 class="text-center mb-4">Contactez-nous</h1>
        <form action="contact.php" method="POST" class="shadow p-4 rounded bg-light">
            <div class="mb-3">
                <label for="name" class="form-label">Nom :</label>
                <input type="text" id="name" name="name" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email :</label>
                <input type="email" id="email" name="email" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="subject" class="form-label">Sujet :</label>
                <input type="text" id="subject" name="subject" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="message" class="form-label">Message :</label>
                <textarea id="message" name="message" rows="5" class="form-control" required></textarea>
            </div>

            <div class="text-center">
                <button type="submit" class="btn btn-primary">Envoyer</button>
            </div>
        </form>
    </div>

    <!-- Lien vers le JS Bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php
// Connexion à la base de données
$servername = "localhost";
$username = "root";
$password = "";
$database = "salle_sport";

// Créer une connexion
$conn = new mysqli($servername, $username, $password, $database);

// Vérifier la connexion
if ($conn->connect_error) {
    die("Échec de la connexion : " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $subject = $_POST['subject']; 
    $message = $_POST['message'];

    // Préparer et exécuter l'insertion dans la base de données
    $stmt = $conn->prepare("INSERT INTO messages (name, email, sujet, message) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $email, $subject, $message);

    if ($stmt->execute()) {
        echo '<div class="alert alert-success text-center mt-4">Votre message a été envoyé avec succès !</div>';
    } else {
        echo '<div class="alert alert-danger text-center mt-4">Erreur lors de l\'envoi du message : ' . $conn->error . '</div>';
    }

    $stmt->close();
}
$conn->close();
?>
