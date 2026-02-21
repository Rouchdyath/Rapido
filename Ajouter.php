<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RAPIDO - Ajouter une Course</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
</head>
<body>
    <div class="fixed-top mb-3">
        <?php include ('menu.php'); ?> 
    </div>

    <div class="container mt-5 pt-5">
        <h4 class="pt-3 mb-3 text-primary fw-bold">Ajouter une nouvelle Course</h4>

        <!-- Alerte de success  ! -->
        <?php
        if (isset($_GET['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show" >
                Course ajoutée avec succès.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>

            </div>
        <?php endif; ?>

        <!-- Alerte d'erreur ! -->
        <?php
        if (isset($_GET['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show" >
                
                    Une erreure est survenue . veuillez réessayer.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

       <!-- Formulaire d'ajout d'une course ! -->
            <form action="tr_ajouter_course.php" method="post" enctype="multipart/form-data">
                <div class="mb-3">
                    <label for="" class="form-label fw-bold">Point de départ</label>
                    <input type="text" class="form-control" name="point_depart" placeholder="Ex : cotonou" required>
                </div>

                <div class="mb-3">
                    <label for="" class="form-label fw-bold">Point d'arrivée</label>
                    <input type="text" class="form-control" name="point_arrivee" placeholder="Ex : porto-novo" required>
                </div>

                <div class="mb-3">
                    <label for="" class="form-label fw-bold">Date et heure prevues</label>
                    <input type="datetime-local" class="form-control" name="date_heure" required>
                </div>

                <div class="mb-3">
                    <label for="" class="form-label fw-bold">Image vehicule </label>
                    <input type="file" class="form-control" name="image_vehicule" required>
                </div>

                <button type="submit" class="btn btn-primary" name="submit">Ajouter la courses</button>

            </form>
    </div>
    <script src="js/bootstrap.bundle.min.js"></script>     
</body>
</html>