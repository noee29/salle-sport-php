<?php
require_once "../include/header.php";
require_once "../config/database.php";

?>


<div class="container d-flex justify-content-center mt-5">
  <div class="col-md-6 col-lg-4">
    <h1 id="logintxt" class="text-center mb-4">Connexion</h1>
    <form action="" method="post" class="p-4 border rounded shadow-sm bg-light">
      <div class="input-group mb-3">
        <span class="input-group-text" id="basic-addon1">@</span>
        <input name="email" type="text" class="form-control" placeholder="Mail" aria-describedby="basic-addon1" required>
      </div>

      <div class="input-group mb-4">
        <span class="input-group-text" id="basic-addon2">#</span>
        <input type="password" name="password" class="form-control" placeholder="Password" aria-describedby="basic-addon2" required>
      </div>

      <div class="d-grid">
        <button type="submit" class="login-btn btn btn-primary btn-block">Se connecter</button>
      </div>
    </form>
    <div class="mt-3 text-center">
      <p>Pas encore inscrit ? <a href="inscription.php">Créer un compte</a></p>
    </div>
  </div>
</div>

<?php

if ($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST["email"]) && isset($_POST["password"])) {
    $email = $_POST["email"];
    $password = $_POST["password"];

    try {
        $query = "SELECT * FROM utilisateurs WHERE email = :email";
        $prepareQuery = $pdo->prepare($query);
        $prepareQuery->bindParam(":email", $email);
        $prepareQuery->execute();
        $result = $prepareQuery->fetch(PDO::FETCH_ASSOC);

        if (!$result) {
            echo '<div class="alert alert-danger" role="alert">Erreur : utilisateur introuvable</div>';
            return;
        }

        if (!password_verify($password, $result["password"])) {
            echo '<div class="alert alert-danger" role="alert">Mot de passe incorrect</div>';
            return;
        }

        $_SESSION["user_id"] = $result["user_id"];
        $_SESSION["username"] = htmlspecialchars($result["nom"]);
        $_SESSION["is_admin"] = $result["is_admin"];

        if ($result["is_admin"]) {
            header("Location: ../admin/dashboard.php");
        } else {
            header("Location: ../public/index.php");
        }
        exit();
    } catch (PDOException $e) {
        echo '<div class="alert alert-danger" role="alert">Erreur de connexion à la base de données : ' . htmlspecialchars($e->getMessage()) . '</div>';
    }
}
?>
</body>
</html>
