<?php session_start();
include_once "entete.php" ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="bootstrap-5.3.8-dist/css/bootstrap.css">
    <title>Document</title>
</head>
<body>
    
    <div>
        <form action="inserer_an.php" method="post">
            <label for="an">Annee Academique</label>
            <input type="text" name="anneeacad" placeholder="Ex:2021" required focus id="an" maxlength="4"></br><hr>
            <input type="submit" id="enr" name="enr" value="enregistre">
            <input type="reset" id="annuel" name="annuel" value="Annuler">
        </form>
    </div>
    <?php
    if(isset($_SESSION['info'])){
        // MESSAGE D'ENREGISTREMENT OU REUSSITE ENREGISTRE
        echo "<b id'info'>".$_SESSION['info']."</br>";
        session_destroy();

    }
    ?>
    <div id="aff">
    <table class="table table-striped table-condensed table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Annee Academique</th>
            </tr>
        </thead>
        <tbody>
            <?php
            //INCLUSION LE FICHIER CONNEXION A LA BD
            include_once "connexion.php";

            //SELECTION DES TOUTES LES LIGNES DE LA RABLE annee
            $aff = $con->query('SELECT * FROM anneeac');


            //PARCOURS LES ENREGISTREMENTS AVEC FETCH
            while ($donnee = $aff->fetch()) {
                echo "<tr>";
                echo "<td>" . $donnee['idannee'] . "</td>";
                echo "<td>" . $donnee['detailanneea'] . "</td>";
                echo "</tr>";
            }
            ?>
        </tbody>
    </table>
</div>
<?php include_once "pied.php";?>
</body>
</html>



