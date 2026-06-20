<?php

include_once "fonctions/fonctionsGestion.php";
include_once "fonctions/fonctionsAccesDonnees.php";


if (isset($_POST['valider'])) {
    $login = trim($_POST['login']);
    $mdp = trim($_POST['mdp']);

    if (verifier($login, $mdp)) {
        // Si c'est bon, on redirige vers l'accueil (le programme)
        header("Location: index.php?action=defaut");
        exit(); 
    } else {
        // Si c'est mauvais, on affiche l'erreur sur la page de connexion
        ajouterErreur("Login ou mot de passe incorrect !");
        include "./vue/VueConnexion.php";
    }
} else {
    
    include "./vue/VueConnexion.php";
}

?>