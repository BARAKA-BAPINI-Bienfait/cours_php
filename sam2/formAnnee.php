<?php session_start();
include_once "connexion.php";
include_once "entete.php"; 
?>

<div class="modal fade" id="myModal"
    _ tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="close">
                    <span aria-hidden="true">&times;</span>
                </button>
                <h5 class="modal-title">Inserer annee</h5>
            </div>
            <div class="modal-body">
                <div class="container">
                        <form action="inserer_an.php" method="post">
                            <label for="an">Annee Academique</label>
                            <input class="form-control" type="text items-center" name="anneeacad" placeholder="Ex:2021" required focus id="an" maxlength="4"></br>
                            <hr>
                            <input class="btn btn-outline-success" type="submit" id="enr" name="enr" value="enregistre">
                            <input class="btn btn-outline-warning" type="reset" id="annuel" name="annuler" value="Annuler">
                        </form>
                    </div>
                </div>
                <div class="model-footer">
                    <button type="button" class="btn btn-default " data-dismiss="modal">Fermer</button>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container">
    <?php
    if (isset($_SESSION['info'])) {
        // MESSAGE D'ENREGISTREMENT OU REUSSITE ENREGISTRE
        echo "<b id'info'>" . $_SESSION['info'] . "</br>";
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
</div>