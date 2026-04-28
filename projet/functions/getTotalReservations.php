<?php
// Récupérer le nombre total de réservationsvations pour un utilisateur donné
$query = "
SELECT COUNT(*) AS total_reservations FROM reservations WHERE user_id = :user_id;
";
$prepareQuery = $pdo->prepare($query);
$prepareQuery->bindParam(':user_id', $user_id, PDO::PARAM_INT);
$prepareQuery->execute();
$result = $prepareQuery->fetch();

return $result['total_reservations'];
?>


