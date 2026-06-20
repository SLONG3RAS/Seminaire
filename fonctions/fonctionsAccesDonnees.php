<?php
/**
 * @access private
 * @return object
 */
function chargeJSONseminaire()
{
    $json = file_get_contents('data/seminaire.json');
	if ($json === false) {
    echo "Erreur : impossible de lire le fichier";
	} else {
	$data = json_decode($json);
	}
	return $data;
}

/**
 * @access private
 * @return object
 */
function chargeJSONprofessions()
{
    $json = file_get_contents('data/professions.json');
	return json_decode($json);
}



/**
 * @access private
 * @param object $doc
 */
function sauveJSONseminaire($doc){
	$json = json_encode($doc, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    file_put_contents('data/seminaire.json', $json);
}


/**
 * @access private
 * @return object
 */
function chargeJSONadmin()
{
    $json = file_get_contents('data/admin.json');
	return json_decode($json);
}

/**
 * Retourne l'intitulé du séminaire
 * @return string
 */
function donnerIntituleSeminaire()
{
    $data = chargeJSONseminaire();
	return $data->seminaire->intitule;



}

/**
 * Retourne la liste de tous les créneaux horaires, heures de début des conférences
 * le tableau retourné commence à l'indide 0
 * @return  array  
 * 
 */
function donnerLesHeuresCreneaux(){

	$data = chargeJSONseminaire();
	$LesCreneaux = $data->seminaire->creneau;
	foreach ($LesCreneaux as $creneau){
		$unCreneau[] = $creneau->heure;
	}
	return $unCreneau;
	
}

/**
 * Retourne toutes les conférences commençant à l'heure donnée sous forme d'un tableau
 * @param chaîne $heure
 * @return  array Tableau d'objets conférences 
 */
function donnerLesConferences($heure){
	$data = chargeJSONseminaire();
	$lesConf = array();
	foreach ($data->seminaire->creneau as $unCreneau) {
		if ($unCreneau->heure == $heure) {
			$LesConfs = $unCreneau->conference;
		}
	}
	return $LesConfs;	
}


/**
 * Enregistre les informations d'un visiteur
 * @param string $nom
 * @param string $prenom
 * @param string $mail
 * @param string $ville
 * @param string $profession
 */
function sauverDonneesInscription($nom, $prenom,$mail,$ville, $profession){
	$visiteur = array(
		"nom" => $nom,
        "prenom" => $prenom,
        "mail" => $mail,
        "ville" => $ville,
        "profession" => $profession
    );
	$_SESSION['visiteur']=$visiteur;	
}

/**
 * Retourne toutes les professions possibles
 * le tableau retourné commence à l'indice 0
 * @return  array Tableau de chaînes de caractères 
 */
function donnerLesProfessions(){
	$data = chargeJSONprofessions();
	return $data;
}

/**
 * Vérifie si le visiteur a déjà rempli son formulaire d'inscription
 * @return booléen
 */
function estInscrit(){
	if (isset($_SESSION['visiteur'])) {
        return true;
    } else {
        return false;
    }
}

/**
 * Enregistre un participant et ses choix de conférences
 * @param array $lesChoix : les choix du participant
 */
function  enregistre($lesChoix){
	$data = chargeJSONseminaire();
	if (!isset($_SESSION)) {
        session_start();
    }
    $visiteur = $_SESSION['visiteur'];

	foreach ($data->seminaire->creneau as $unCreneau){
		$heure = $unCreneau->heure;

		if (isset($lesChoix[$heure])) {
			$confChoix = $lesChoix[$heure];

			foreach($unCreneau->conference as $lesConf){
				if ($lesConf->id == $confChoix){
			
					$lesConf->participants[] = $visiteur;
				}

			}


	}

	}

sauveJSONseminaire($data);


}

/**
 * Retourne toutes conférences sous forme d'un tableau
 * Le tableau commençe à l'indice 0
 * Chaque ligne du tableau contient les information sur une conférence :
 * son id, son creneau,sa description, son intervenant, sa salle et son nbPlaces
 * @return array Tableau d'objets conférences
 */
function donnerToutesLesConferences(){
	$data = chargeJSONseminaire();
    $lesConfs = array();

    // On parcourt chaque créneau horaire
    foreach ($data->seminaire->creneau as $unCreneau) {
        $heure = $unCreneau->heure; // On récupère l'heure du créneau

        // Pour chaque créneau, on parcourt ses conférences
        foreach ($unCreneau->conference as $uneConf) {
            
            // On ajoute l'information du créneau à l'objet conférence 
            // pour qu'il soit complet selon ton énoncé
            $uneConf->creneau = $heure;

            // On ajoute la conférence au tableau final
            $lesConfs[] = $uneConf;
        }
    }

    return $lesConfs; 
}

function donnerParticipants($numConference) {
    $data = chargeJSONseminaire();
    
    foreach ($data->seminaire->creneau as $unCreneau) {
        foreach ($unCreneau->conference as $uneConf) {
            if ($uneConf->id == $numConference) {
                // On vérifie si la clé participants existe ET n'est pas vide
                if (isset($uneConf->participants) && is_array($uneConf->participants)) {
                    return $uneConf->participants;
                }
                return array();
            }
        }
    }
    return array();
}

?>

