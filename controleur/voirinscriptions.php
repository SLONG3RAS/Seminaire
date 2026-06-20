<?php
include_once "fonctions/fonctionsGestion.php";
include_once "fonctions/fonctionsAccesDonnees.php";

if (!estAdmin()) {
    ajouterErreur("Accès réservé aux administrateurs.");
    header("Location: index.php?action=connexion");
    exit();
}

// 2. On récupère la liste de toutes les conférences
$lesConferences = donnerToutesLesConferences();

include "vue/VueVoirInscriptions.php";   

?>
