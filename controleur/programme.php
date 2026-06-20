<?php
include_once "fonctions/fonctionsAccesDonnees.php";
$creneau = donnerLesHeuresCreneaux();


$tabConfs[0] = donnerLesConferences($creneau[0]); 
$tabConfs[1] = donnerLesConferences($creneau[1]); 
$tabConfs[2] = donnerLesConferences($creneau[2]); 
$tabConfs[3] = donnerLesConferences($creneau[3]); 





include "./vue/entete.php";
include "./vue/vueProgramme.php";
include "./vue/pied.php";

?>