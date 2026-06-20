<?php
include_once "fonctions/fonctionsGestion.php";
include_once "fonctions/fonctionsAccesDonnees.php";



if (!isset($_SESSION['inscrit']) && !estAdmin()) {
    header("Location: ./?action=inscription");
    exit();
}

if (isset($_POST["choix"])) {
    
    
    enregistre($_POST["choix"]);
    
    echo "Inscription confirmée ! Vous êtes bien enregistré dans le fichier.";  
    exit(); 

} 

$creneau = donnerLesHeuresCreneaux();

$tabConfs[0] = donnerLesConferences($creneau[0]); 
$tabConfs[1] = donnerLesConferences($creneau[1]); 
$tabConfs[2] = donnerLesConferences($creneau[2]); 
$tabConfs[3] = donnerLesConferences($creneau[3]); 



include "./vue/vueChoixconferences.php";

?>