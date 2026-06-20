<?php 
include "./vue/entete.php";
?> <h2>Liste des inscriptions par conférence</h2>

<?php
foreach ($lesConferences as $conf) {
    ?>
    <h3><?php echo $conf->creneau; ?> : <?php echo $conf->description; ?></h3>
    <p>Intervenant : <?php echo $conf->intervenant; ?> | Salle : <?php echo $conf->salle; ?></p>

    <?php
    $lesInscrits = donnerParticipants($conf->id);

    if (count($lesInscrits) > 0) {
        ?>
        <table border="1">
            <thead>
                <tr>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Profession</th>
                    <th>Ville</th>
                    <th>Email</th>
                </tr>
            </thead>
            <tbody>
                <?php
                foreach ($lesInscrits as $unParticipant) {
        
                    if (is_object($unParticipant)) { 
                        ?>
                        <tr>
                            <td><?php echo $unParticipant->nom; ?></td>
                            <td><?php echo $unParticipant->prenom; ?></td>
                            <td><?php echo $unParticipant->profession; ?></td>
                            <td><?php echo $unParticipant->ville; ?></td>
                            <td><?php echo $unParticipant->mail; ?></td>
                        </tr>
                        <?php
                    } 
                } 
                ?>
            </tbody>
        </table>
        <?php
    } else {
        ?>
        <p>Aucun participant inscrit à cette conférence.</p>
        <?php
    }
    ?>
    <br>
    <?php
} 


include "./vue/pied.php";
?>