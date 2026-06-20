<!DOCTYPE html>
<html>
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
        <link href="css/style.css" rel="stylesheet" type="text/css">
        <title></title>
        <style>
            .nav-menu {
                width: 100%;
                background-color: #2c3e50;
                margin-bottom: 20px;
                border-collapse: collapse;
            }
            .nav-menu td {
                padding: 15px;
                text-align: center;
            }
            .nav-menu a {
                color: #ecf0f1;
                text-decoration: none;
                font-family: Arial, sans-serif;
                font-weight: bold;
                transition: color 0.3s ease;
            }
            .nav-menu a:hover {
                color: #3498db;
            }
        </style>
    </head>
<?php
include_once "fonctions/fonctionsAccesDonnees.php";
include_once "fonctions/fonctionsGestion.php";
?>
<body>
    <h1><?php echo donnerIntituleSeminaire(); ?> </h1>
    <table class="nav-menu">
        <tr>
            <td><a href="./?action=inscription">Inscription</a></td>
            <td><a href="./?action=programme">Voir le programme</a></td>
            
            <?php if (isset($_SESSION['inscrit']) || estAdmin()) { ?>
                <td><a href="./?action=choixconferences">Choisir ses conférences</a></td>
            <?php } ?>

            <td><a href="./?action=connexion">Connexion admin</a></td>
            
            <?php 
            
            if (estAdmin() || isset($_SESSION['inscrit'])) { 
            ?>
                <?php if (estAdmin()) { ?>
                    <td><a href="./?action=voirinscriptions">Voir les inscrits</a></td>
                <?php } ?>
                
                <td><a href="./?action=deconnexion">Déconnexion</a></td>
            <?php } ?>
    </tr>
</table>