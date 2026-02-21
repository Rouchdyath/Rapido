<?php
include "connexion.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $point_depart  = mysqli_real_escape_string($connexion, $_POST['point_depart']);
    $point_arrivee = mysqli_real_escape_string($connexion, $_POST['point_arrivee']);
    $date_heure    = mysqli_real_escape_string($connexion, $_POST['date_heure']);

    // Gestion de l'image
    $image = $_FILES['image_vehicule']['name'];
    $tmp   = $_FILES['image_vehicule']['tmp_name'];
    move_uploaded_file($tmp, "image/" . $image);

    $requete = "INSERT INTO courses (point_depart, point_arrivee, date_heure, image_vehicule, statut) 
            VALUES ('$point_depart', '$point_arrivee', '$date_heure', '$image', 'en attente')";

    $execution = mysqli_query($connexion, $requete);

    if ($execution) {
        header("Location: ajouter.php?success=1");
    } else {
        die("Erreur SQL : " . mysqli_error($connexion));
    }

} else {
    header("Location: ajouter.php?error=1");
}
?>