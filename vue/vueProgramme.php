
<table>  
	<tr>
        <th><?php echo $creneau[0]; ?></th>
        <th>Intervenant</th>
        <th>Salle</th>
    </tr>
    <?php foreach ($tabConfs[0] as $uneConf) { ?>
    <tr>
        <td><?php echo $uneConf->description; ?></td>
        <td><?php echo $uneConf->intervenant; ?></td> 
        <td><?php echo $uneConf->salle; ?></td>
    </tr>
    <?php } ?>

    <tr>
        <th><?php echo $creneau[1]; ?></th>
        <th>Intervenant</th>
        <th>Salle</th>
    </tr>
    <?php foreach ($tabConfs[1] as $uneConf) { ?>
    <tr>
        <td><?php echo $uneConf->description; ?></td>
        <td><?php echo $uneConf->intervenant; ?></td> 
        <td><?php echo $uneConf->salle; ?></td>
    </tr>
    <?php } ?>

    <tr>
        <th><?php echo $creneau[2]; ?></th>
        <th>Intervenant</th>
        <th>Salle</th>
    </tr>
    <?php foreach ($tabConfs[2] as $uneConf) { ?>
    <tr>
        <td><?php echo $uneConf->description; ?></td>
        <td><?php echo $uneConf->intervenant; ?></td> 
        <td><?php echo $uneConf->salle; ?></td>
    </tr>
    <?php } ?>

    <tr>
        <th><?php echo $creneau[3]; ?></th>
        <th>Intervenant</th>
        <th>Salle</th>
    </tr>
    <?php foreach ($tabConfs[3] as $uneConf) { ?>
    <tr>
        <td><?php echo $uneConf->description; ?></td>
        <td><?php echo $uneConf->intervenant; ?></td> 
        <td><?php echo $uneConf->salle; ?></td>
    </tr>
    <?php } ?>
</table>


