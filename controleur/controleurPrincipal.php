<?php
function controleurPrincipal($action){
    $lesActions = array();
    $lesActions["defaut"] = "programme.php";
    $lesActions["inscription"] = "inscription.php";
    $lesActions["choixconferences"] = "choixconferences.php";
    $lesActions["connexion"] = "connexion.php";
    $lesActions["voirinscriptions"] = "voirinscriptions.php";
    $lesActions["deconnexion"] = "deconnexion.php";
    
    $lesActions["validerConnexion"] = "connexion.php";

    
    
    if (array_key_exists ( $action , $lesActions )){
        return $lesActions[$action];
    }
    else{
        return $lesActions["defaut"];
    }

}

?>