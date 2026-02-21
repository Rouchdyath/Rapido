<?php
include "connexion.php";

//  Récuperer seullement les courses  en cours
$req_en_cours = "SELECT c.course_id, c.point_depart, c.point_arrivee, c.date_heure, c.statut, c.image_vehicule, CONCAT(ch.nom, ' ', ch.prenom) AS chauffeur_nom 
                    FROM courses c 
                    LEFT JOIN chauffeurs ch ON c.chauffeur_id = ch.chauffeur_id 
                    WHERE c.statut = 'en cours'
                    ORDER BY c.date_heure DESC";
$res_en_cours = mysqli_query($connexion, $req_en_cours);
?>

<!DOCTYPE html>
<html lang="en">    
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RAPIDO - Terminée une  courses</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
</head>
<body>
    <div class="fixed-top mb-3">
        <?php include ('menu.php'); ?>  
    </div>

    <div class="container mt-5 pt-5">
        <h4 class="pt-3 mb-3 text-primary fw-bold">Terminer une course</h4>

        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show">Course terminée avec succès.
                <button type="button" class="btn-close" data-bs-dismiss="alert" ></button>
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show">Erreur lors de la terminaison de la course.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if (mysqli_num_rows($res_en_cours) > 0): ?>
            <form action="tr_terminer_course.php" method="post">
                <div class="mb-3">
                    <label for="" class="form-label fw-bold"> Sélectionner la courses à terminée</label>
                    <select name="course_id" id="course_id" class="form-select" required>
                        <option value="">-- Choisir une courses en cours  --</option>
                        <?php while ($course = mysqli_fetch_assoc($res_en_cours)): ?>
                            <option value="<?php echo $course['course_id']; ?>">
                                    #<?php echo $course['course_id'] ?> - 
                                    <?php echo htmlspecialchars($course['point_depart']) ;?> vers 
                                    <?php echo htmlspecialchars($course['point_arrivee']); ?> 
                                    | Chauffeur: <?php echo htmlspecialchars($course['chauffeur_nom'] ?? 'Non affecté'); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>

                </div>
                <button type="submit" name="submit" class="btn btn-primary">Courses Terminée</button>
            </form>
        <?php else: ?>
            <div class="alert alert-info">Aucune course en cours pour le moment.</div>
        <?php endif; ?>
    </div>
    <script src="js/bootstrap.bundle.min.jss"></script>
</body>
</html>
