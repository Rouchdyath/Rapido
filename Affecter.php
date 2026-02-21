<?php
include "connexion.php";
//Récuperer les courses en attente sans chauffeur
$req_courses = "SELECT course_id, point_depart, point_arrivee, date_heure 
                FROM courses
                WHERE statut = 'en attente' AND chauffeur_id IS NULL 
                ORDER BY date_heure DESC";
$res_courses = mysqli_query($connexion, $req_courses);

//Récuperer les chauffeurs disponibles 
$req_chauffeurs = "SELECT chauffeur_id, nom, prenom, telephone 
                    FROM chauffeurs
                    WHERE disponible = 1
                    ORDER BY nom ASC";
$res_chauffeurs = mysqli_query($connexion, $req_chauffeurs);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RAPIDO - Affecter un Chauffeur</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
</head>
<body>
    <div class="fixed-top mb-3">
        <?php include "menu.php"; ?>
    </div>

    <div class="container mt-5 pt-5">
        <h4 class="pt-3 mb-3 text-primary fw-bold">Affecter un Chauffeur</h4>

        <!-- Alerte de success  ! -->
        <?php
        if (isset($_GET['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show" >
                Chauffeur affecté avec succès.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Alerte d'erreur ! -->
        <?php
        if (isset($_GET['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show" >
                Une erreure est survenue.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Formulaire d'affectation d'un chauffeur ! -->
         <?php if (mysqli_num_rows($res_courses) > 0 && mysqli_num_rows($res_chauffeurs) > 0): ?>
            <form action="tr_affecter_chauffeur.php" method="post">
                <div class="mb-3">
                    <label for="" class="form-label fw-bold">Sélectionner une course(en attente)</label>
                    <select name="course_id" class="form-select" required>
                        <option value="">-- choisir une course -- </option>
                        <?php while ($course = mysqli_fetch_assoc($res_courses)): ?>
                            <option value="<?php echo $course['course_id']; ?>">
                                #<?php echo $course['course_id']; ?> - 
                                <?php echo htmlspecialchars($course['point_depart']);?> vers 
                                <?php echo htmlspecialchars($course['point_arrivee']); ?>
                                (<?php echo $course['date_heure']; ?>)
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="" class="form-label fw-bold">Sélectionner un chauffeur disponible</label>
                    <select name="chauffeur_id" class="form-select" required>
                        <option value="">-- Choisir un chauffeur --</option>
                        <?php while ($ch = mysqli_fetch_assoc($res_chauffeurs)): ?>
                            <option value="<?php echo $ch['chauffeur_id']; ?>">
                                <?php echo htmlspecialchars($ch['nom']) . " " . htmlspecialchars($ch['prenom']); ?>
                                -Tel: <?php echo htmlspecialchars($ch['telephone']); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary" name="submit">Affecter le chauffeur</button>
            </form>
            <?php elseif(mysqli_num_rows($res_courses) == 0): ?>
                <div class="alert alert-info">
                    Aucune course en attente sans chauffeur

                </div>
        <?php else: ?>
        <div  class = 'alert alert-warning'>
            Aucun chauffeur disponible pour le moment 
        </div>
        <?php endif; ?>
    </div>
    <script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>