<?php
include "connexion.php";

if(isset($_POST['submit'])){
    $course_id = $_POST['course_id'];
    $chauffeur_id = $_POST['chauffeur_id'];

    if ($course_id >0 && $chauffeur_id >0) {
        //Mise a jour : Affecter le chauffeur et passer le statute à "en cours"
        $requette = "UPDATE courses SET chauffeur_id = '$chauffeur_id', statut = 'en cours' 
        WHERE course_id = '$course_id' AND statut = 'en attente'";
        $execution  = mysqli_query($connexion, $requette);

        if ($execution && mysqli_affected_rows($connexion) > 0 ) {
            header("Location: Affecter.php?success=1");
        } else {
            header("Location: Affecter.php?error=1");
        }
    } else {
        header("Location: Affecter.php?error=1");
    }    
} else {
    header("Location: Affecter.php");
}
