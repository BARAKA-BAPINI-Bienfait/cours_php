<?php session_start();
include_once "connexion.php";
include_once "entete.php";
?>
<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="close">
                    <span aria-hidden="true">&times;</span>
                </button>
                <h4 class="modal-title" id="exampleModalLabel">Inserer Faculte</h4>
            </div>
            <div class="modal-body">
                <form action="#" method="post">
                    <div class="form-group">
                        <label for="" class="control-label">Sigle :</label>
                        <input class="form-control" type="text" name="siglefac" placeholder="SIG" required focus id="siglefac">
                        <label for="" class="control-label">Description: </label>
                        <input type="text" class="form-control" name="detailfac" placeholder="Description" required id="detailfac">
                        <hr />
                        <input class="btn btn-success" type="submit" id="enr" name="enr" value="Enregistre">
                        <input class="btn btn-warning" type="reset" id="annuler" name="annuler" value="Annuler">
                    </div>
                </form>
            </div>
            <div class="modal-footer">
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
        echo "<b id='info'>" . $_SESSION['info'] . "</br>";
    }
    ?>
    <div id="aff">
        <button type="button" class="mt-2 mb-2 btn btn-primary" data-toggle="modal" data-target="#myModal">
            Nouvelle entree
        </button>
        <table class="table table-striped table-condensed table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th><input type="checkbox"></th>
                    <th>Operation</th>
                    <th>Sigle</th>
                    <th>Description</th>
                </tr>
            </thead>
            <tbody>
                <?php
                //INCLUSION LE FICHIER CONNEXION A LA BD
                //SELECTION DES TOUTES LES LIGNES DE LA RABLE annee
                $aff = $con->query('SELECT * FROM faculte');
                


                //PARCOURS LES ENREGISTREMENTS AVEC FETCH
                while ($donnee = $aff->fetch()) {
                    echo "<tr>";
                    echo "<td>" . $i++ . "</td>"; ?>
                    <td><input type="checkbox"></td>
                    <td>
                        <div class="dropdown">
                            <button class="btn btn-default btn-xs dropdown toggle" data-toggle="dropdown">
                                <i class="fa fa-bars"></i><span class="caret"></span>
                            </button>
                            <ul class="dropdown-menu">
                                <li><a href="#">Modifier</a></li>
                                <li><a href="#">Supprimer</a></li>
                            </ul>
                        </div>
                    </td>
                <?php
                    echo 'td' . $donnee['siglefac'] . '</td>';
                    echo 'td' . $donnee['detailfac'] . '</td>';
                    echo '</tr>';
                }
                ?>
            </tbody>
        </table>
    </div>
</div>