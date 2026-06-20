<?php
/**
 * Vérifie le login et le mot de passe afin d'autoriser ou pas le visiteur à visualiser les inscriptions
 * @param string $login
 * @param string $mdp
 */
function verifier($login,$mdp){
   $data = chargeJSONadmin();
    
   
    if (empty($login) || empty($mdp)) {
        return false;
    }

    foreach ($data->users as $unUser) {
       
        if ($unUser->login === $login && $unUser->mdp === $mdp) {
            $_SESSION['admin'] = 1;
            return true;
        }
    }  
    return false;

}



   

/**
 * Retourne vrai si le visiteur est un administrateur connecté <br> et autorisé à visualiser les inscriptions
 * @return booléen
 */
function estAdmin(){
   return isset($_SESSION['admin']) && $_SESSION['admin'] == true;
   
}

/**
 * Vérifie les données saisies
 * @param string $nom
 * @param string $prenom
 * @param string $mail
 * @param string $ville
 */
function verifierDonneesInscription($nom, $prenom, $mail, $ville)
{
  
    if ($nom=="" || $prenom=="" || $mail=="" || $ville=="" )
   {
		ajouterErreur("Chaque champ suivi du caractère * est obligatoire");
     
   }
   if (!preg_match("/^[-a-z0-9\._]+@[-a-z0-9\.]+\.[a-z]{2,4}$/i", $mail))
		ajouterErreur("Le format de l'email n'est pas valide");

}
/*					 FONCTIONS DE GESTION DES ERREURS			*/


/**
 * @access private
 * @param string $msg
 */
function ajouterErreur($msg)
{
   if (!isset($_SESSION['erreurs'])) {
      $_SESSION['erreurs'] = array();
   }
   $_SESSION['erreurs'][] = $msg;
}
/**
 * Retourne le nombre de messages d'erreurs de saisie
 * @return int
 */
function donnerNbErreurs()
{
   if (!isset($_SESSION['erreurs'])) 
   {
      return 0;
   }
   else
   {
      return count($_SESSION['erreurs']);
   }
}
/**
 * Affiche toutes les erreurs de saisie
 */
function afficherErreurs()
{
   if (isset($_SESSION['erreurs'])) {
      echo '<div class="erreur"><ul>';
      foreach($_SESSION['erreurs'] as $erreur) {
         echo "<li>$erreur</li>";
      }
      echo '</ul></div>';
      // Très important : on vide les erreurs après affichage pour ne pas qu'elles restent
      unset($_SESSION['erreurs']);
   }
}

?>
