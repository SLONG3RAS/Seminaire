<?php 
include "./vue/entete.php";
?>
<form action="./?action=choixconferences" method="POST">
	<table>  
	<tr>
        <th><?php echo $creneau[0]; ?></th>
    </tr>
    <?php foreach ($tabConfs[0] as $uneConf) { ?>
    <tr>
        <td><?php echo $uneConf->description; ?></td>
        <td><?php echo $uneConf->salle; ?></td>
		<td><input type="radio" name="choix[<?php echo $creneau[0]; ?>]" value="<?php echo $uneConf->id; ?>"></td>
    </tr>
	
    <?php } ?>
			
	<tr>
        <th><?php echo $creneau[1]; ?></th>
    </tr>
    <?php foreach ($tabConfs[1] as $uneConf) { ?>
    <tr>
        <td><?php echo $uneConf->description; ?></td>
        <td><?php echo $uneConf->salle; ?></td>
		<td><input type="radio" name="choix[<?php echo $creneau[1]; ?>]" value="<?php echo $uneConf->id; ?>"></td>
    </tr>
    <?php } ?>
	    
	<tr>
        <th><?php echo $creneau[2]; ?></th>

    </tr>
    <?php foreach ($tabConfs[2] as $uneConf) { ?>
    <tr>
        <td><?php echo $uneConf->description; ?></td>
        <td><?php echo $uneConf->salle; ?></td>
		<td><input type="radio" name="choix[<?php echo $creneau[2]; ?>]" value="<?php echo $uneConf->id; ?>"></td>
    </tr>
    <?php } ?>
	
	<tr>
        <th><?php echo $creneau[3]; ?></th>

    </tr>
    <?php foreach ($tabConfs[3] as $uneConf) { ?>
    <tr>
        <td><?php echo $uneConf->description; ?></td>
        <td><?php echo $uneConf->salle; ?></td>
		<td><input type="radio" name="choix[<?php echo $creneau[3]; ?>]" value="<?php echo $uneConf->id; ?>"></td>
    </tr>
    <?php } ?>
	<table>
		<tr>
			<td><input type="submit" value="valider" name="btn"></td>
			<td><input type="reset" value="annuler" name="btn"></td>
		<tr>
	</table>
</form>

<?php 
include "./vue/pied.php";
?>
