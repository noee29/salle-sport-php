<?php
require_once '../config/database.php';

function getReservation($id)
{
    global $pdo;

    // Récupérer les informations d'un créneau de réservation spécifique
    $query = "
    SELECT reservations.id, reservations.reservation_status, creneaux.date, creneaux.heure_debut, creneaux.heure_fin 
    FROM reservations 
    JOIN creneaux ON reservations.creneaux_id = creneaux.id
    WHERE reservations.id = :id";
    
    $prepareQuery = $pdo->prepare($query);
    $prepareQuery->bindParam(':id', $id, PDO::PARAM_INT);
    $prepareQuery->execute();
    $result = $prepareQuery->fetch();

    return $result; // Retourne les informations de la réservation
}
