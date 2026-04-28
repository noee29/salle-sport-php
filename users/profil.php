<?php

require_once "../include/header.php";
require_once "../functions/getUser.php";
// require_once "../functions/getTotalUsersReservations.php";

// Récupération des informations de l'utilisateur et des réservations
$user = getUser($_SESSION["user_id"]);
// $total_reservations = getTotalUsersReservations($_SESSION["user_id"]);

?>

<div class="container mt-5">
    <h1 class="text-center mb-4">Profil Utilisateur</h1>

    <div class="card shadow-sm">
        <div class="card-body">
            <h2 class="card-title text-center mb-4">Informations de l'utilisateur</h2>

            <!-- Formulaire de profil utilisateur en lecture seule -->
            <form>
                <div class="mb-3">
                    <label for="id" class="form-label">ID Utilisateur</label>
                    <input type="text" id="id" class="form-control" value="<?= htmlspecialchars($user['user_id']); ?>" readonly>
                </div>

                <div class="mb-3">
                    <label for="username" class="form-label">Nom d'utilisateur</label>
                    <input type="text" id="username" class="form-control" value="<?= htmlspecialchars($user['nom']); ?>" readonly>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" id="email" class="form-control" value="<?= htmlspecialchars($user['email']); ?>" readonly>
                </div>

                <div class="mb-3">
                    <label for="role" class="form-label">Rôle</label>
                    <input type="text" id="role" class="form-control" value="<?= htmlspecialchars($user['is_admin']); ?>" readonly>
                </div>

                <div class="d-grid mt-4">
                    <button type="button" class="btn btn-primary" onclick="window.location.href='../users/edit_profile.php'">Modifier le profil</button>
                </div>
            </form>
        </div>
    </div>
</div>

</body>
</html>
