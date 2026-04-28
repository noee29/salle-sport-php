<?php


$host = 'localhost'; 
$dbname = 'salle_sport'; 
$username = 'root'; 
$password = ''; 

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); 
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}


session_start();

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    // Si l'utilisateur n'est pas connecté, rediriger vers la page de connexion
    header("Location: ../auth/login.php");
    exit;
}

$servername = "localhost";  
$username = "root";        
$password = "";            
$dbname = "salle_sport";   

$creneaux = []; 
try {
    $stmt = $pdo->prepare("SELECT * FROM creneaux where disponible = 1");
    $stmt->execute();
    $creneaux = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "Erreur SQL : " . $e->getMessage();
}
?>

    <div class="container mt-5">
        <h1 class="text-center mb-4">Réservations - Créneaux disponibles</h1>

        <!-- Afficher les créneaux -->
        <?php if (count($creneaux) > 0): ?>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th scope="col">Date</th>
                        <th scope="col">Heure de début</th>
                        <th scope="col">Heure de fin</th>
                        <th scope="col">Réserver</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($creneaux as $creneau): ?>
                        <tr>
                            <td><?= htmlspecialchars($creneau['date']) ?></td>
                            <td><?= htmlspecialchars($creneau['heure_debut']) ?></td>
                            <td><?= htmlspecialchars($creneau['heure_fin']) ?></td>
                            <td>
                                <a href="../users/reserver_creneau.php" class="btn btn-success">Réserver</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="alert alert-warning">Aucun créneau disponible pour le moment.</div>
        <?php endif; ?>
    </div>

