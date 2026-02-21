<?php
$hostname ="localhost";
$username = "root";
$password ="";
$databases ="bd_epp_2024";

$connexion = mysqli_connect($hostname, $username,$password,$databases);
// vérification
if(!$connexion){
    echo "connexion échouée";
} 
?>