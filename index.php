<?php
include "connexion.php";

// Récupérer toutes les courses avec le nom du chauffeur
$requette = "SELECT c.course_id, 
                    c.point_depart, 
                    c.point_arrivee, 
                    c.date_heure, 
                    c.statut, 
                    c.image_vehicule, 
                    CONCAT(ch.nom, ' ', ch.prenom) AS chauffeur
             FROM courses c 
             LEFT JOIN chauffeurs ch ON c.chauffeur_id = ch.chauffeur_id
             ORDER BY c.date_heure DESC";

$execution = mysqli_query($connexion, $requette);

if(!$execution){
    die("Erreur SQL : " . mysqli_error($connexion));
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>RAPIDO - Liste des Courses</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
</head>
<body>

<div class="fixed-top mb-3">
    <?php include ('menu.php'); ?>
</div>

<div class="container mt-5 pt-5">
    <h4 class="pt-3 mb-3 text-primary fw-bold">Liste des Courses</h4>

    <?php if (isset($_GET['delete'])): ?>
        <div class="alert alert-success alert-dismissible fade show">
            Course supprimée avec succès !
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <table class="table table-bordered table-hover mt-3">
        <thead class="table-primary">
            <tr>
                <th>ID</th>
                <th>Point de Départ</th>
                <th>Point d'Arrivée</th>
                <th>Date et Heure</th>
                <th>Chauffeur</th>
                <th>Statut</th>
                <th style="width:120px;">Image</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>

        <?php if(mysqli_num_rows($execution) > 0): ?>
            <?php while($course = mysqli_fetch_assoc($execution)): ?>
                <tr>
                    <td><?= $course['course_id']; ?></td>
                    <td><?= htmlspecialchars($course['point_depart']); ?></td>
                    <td><?= htmlspecialchars($course['point_arrivee']); ?></td>
                    <td><?= $course['date_heure']; ?></td>
                    <td><?= htmlspecialchars($course['chauffeur'] ?? 'Non affecté'); ?></td>

                    <td>
                        <?php if ($course['statut'] == 'en cours'): ?>
                            <span class="badge bg-warning text-dark">En cours</span>
                        <?php elseif ($course['statut'] == 'terminée'): ?>
                            <span class="badge bg-success">Terminée</span>
                        <?php else: ?>
                            <span class="badge bg-secondary">En attente</span>
                        <?php endif; ?>
                    </td>

                    <td>
                        <?php
                        $imageName = $course['image_vehicule'] ?? '';

                        if ($imageName != '') {
                            echo "<img src='image/$imageName' 
                                  class='img-fluid'
                                  style='height:50px; object-fit:cover;'>";
                        } else {
                            echo "Aucune image";
                        }
                        ?>
                    </td>

                    <td>
                        <a class="btn btn-danger btn-sm"
                           href="supprimer_course.php?course_id=<?= $course['course_id']; ?>"
                           onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette course ?')">
                           Supprimer
                        </a>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="8" class="text-center">
                    Aucune course trouvée.
                </td>
            </tr>
        <?php endif; ?>

        </tbody>
    </table>
</div>

<script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>