<?php
include "connexion.php";

//Récupération sécurisée de l'ID passé en paramètre GET

$course_id = (int) $_GET['course_id'];

if ($course_id > 0) {
    //Suppression de la course
    $requette = "DELETE FROM courses WHERE course_id = '$course_id'";
    $execution  = mysqli_query($connexion, $requette);

    if ($execution) {
        header("Location: index.php?delete=1");
    } else {
        header("Location: index.php?error=1");
    }
} else {
    header("Location: index.php?error=1");
}
?>