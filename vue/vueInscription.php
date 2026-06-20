
<?php 
include "./vue/entete.php";
?>
<form action="./?action=inscription" method="POST">
   <table>
      <tr>
         <td>Nouvelle inscription</td>
      </tr>
      <tr>
         <td> Nom*: </td>
         <td><input type="text" name="nom" value="<?php echo $nom; ?>" size="30"></td>
      </tr>
      <tr >
         <td> Prenom*: </td>
         <td><input type="text" name="prenom" value="<?php echo $prenom; ?>" size="30"></td>
      </tr>
      <tr >
         <td> mail*: </td>
         <td><input type="text" name="mail" value="<?php echo $mail; ?>" size="30"></td>
      </tr>
      <tr>
         <td> Ville*: </td>
         <td><input type="text" name="ville"  value="<?php echo $ville; ?>" size="30"></td>
      </tr>
      <tr>
         <td> Profession*: </td>
         <td><SELECT name= "profession">
            <?php
           

            foreach ($lesProfessions->professions as $uneProfession) { ?>
            
            <option value="<?php echo $uneProfession; ?>"> <?php echo $uneProfession; ?> </option>
            
            <?php
            }
            ?>

             </SELECT>
        </td>
      </tr> </table>
 
    <br>
    <table >
      <tr>
         <td ><input type="submit" value="Valider" name="btn">
         </td>
         <td ><input type="reset" value="Annuler" name="btn">
         </td>
      </tr>
      
   </table>
</form>
<?php 

include "./vue/pied.php";
?>