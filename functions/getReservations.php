<?php
require_once '../config/database.php';

function getReservations()
{
    global $pdo;

    // Récupérer toutes les réservations avec les informations des créneaux associés
    $query = "
    SELECT reservations.id, reservations.user_id, reservations.reservation_status, creneaux.date, creneaux.heure_debut, creneaux.heure_fin 
    FROM reservations 
    JOIN creneaux ON reservations.creneaux_id = creneaux.id";
    
    $prepareQuery = $pdo->prepare($query);
    $prepareQuery->execute();
    $result = $prepareQuery->fetchAll();

    return $result; // Retourne toutes les réservations avec les détails des créneaux
}
