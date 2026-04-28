<?php
require_once(__DIR__ . "/../include/header.php");
?>


    <header class="bg-primary text-white text-center py-5">
        <div class="container">
            <h1 class="display-4">Bienvenue à la Salle de Sport</h1>
            <p class="lead">Réservez vos créneaux, gérez vos entraînements et plus encore !</p>
            <a href="../public/creneauxList.php" class="btn btn-light btn-lg mt-3">Commencer</a>
        </div>
    </header>

    <div class="container my-5">
        <div class="row">
            <!-- Section Services -->
            <div class="col-md-4">
                <h2>Nos Services</h2>
                <p>Accès à une large gamme d'équipements, de cours en groupe et de coachs spécialisés pour vous aider à atteindre vos objectifs.</p>
                <a href="../public/infosSup.php" class="btn btn-outline-primary">En savoir plus</a>
            </div>
            <!-- Section Abonnement -->
            <div class="col-md-4">
                <h2>Abonnements</h2>
                <p>Découvrez nos options d'abonnement flexibles pour répondre à vos besoins et budget.</p>
                <a href="../public/abonnements.php" class="btn btn-outline-primary">Voir les plans</a>
            </div>
            <!-- Section Reservations -->
            <div class="col-md-4">
                <h2>Réservations</h2>
                <p>Réservez facilement vos créneaux d'entraînement pour éviter les files d'attente et optimiser votre temps.</p>
                <a href="../public/creneauxList.php" class="btn btn-outline-primary">Réserver maintenant</a>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-dark text-white text-center py-3">
        <div class="container">
            <p>&copy; 2024 Salle de Sport. Tous droits réservés.</p>
        </div>
    </footer>


</html>
