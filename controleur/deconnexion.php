<?php
include_once "fonctions/fonctionsGestion.php";
include_once "fonctions/fonctionsAccesDonnees.php";

$_SESSION = array();


session_destroy();


header("Location: ./?action=defaut");
exit();

?>