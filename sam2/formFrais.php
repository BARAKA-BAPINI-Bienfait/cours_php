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
                <h4 class="modal-title" id="exampleModalLabel">Inserer Frais</h4>
            </div>
            <div class="modal-body">
                <form action="#" method="post">
                    <div class="form-group">
                        <label for="" class="control-label">Description :</label>
                        <input class="form-control" type="text" name="detailfrais" placeholder="A..." required focus id="detailfrais">
                        <label for="" class="control-label">Motant: </label>
                        <input type="text" class="form-control" name="montantfrais" required id="montantfrais" placeholder="somme">
                        <label for="" class="control-label">Post-nom: </label>
                        <input type="text" class="form-control" name="postnomagent" required id="postnomagent">
                        <label for="" class="control-label">Date de creation: </label>
                        <input type="datetime-local" class="form-control" name="datecreationfrais" required id="datecreationfrais" placeholder="Type de frais"></br>
                        <select name="" id="" class="form-control">
                            <option value="">Aucune promotion selectionner</option>
                            <?php
                            $promotion = $con->prepare('SELECT*FROM promotion');
                            $promotion->execute();
                            while($donnee->fetch()){
                            ?>
                                <option value=""><?= htmlspecialchars($donnee['promotion']) ?></option>
                            <?php }
                            $promotion->closeCursor();?>
                        </select></br>
                        <select name="" id="" class="form-control">
                            <option value="">Aucune faculte selectionner</option>
                            <?php
                            $faculte = $con->prepare('SELECT * FROM faculte');
                            $faculte->execute();
                            while($donnee = $faculte->fetch()){
                            ?>
                                <option value=""><?= htmlspecialchars($donnee['siglefac']) ?></option>
                            <?php }
                            $faculte->closeCursor();
                            ?>
                        </select></br>
                        <select name="" id="" class="form-control">
                            <option value="">Aucune annee selectionner</option>
                            <?php
                            $annee = $con->prepare('SELECT*FROM anneeac');
                            $annee->execute();
                            while($donnee=$annee->fetch()){
                            ?>
                                <option value=""><?= htmlspecialchars($donnee['detailannee']) ?></option>
                            <?php }
                            $annee->closeCursor();
                            ?>
                        </select>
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
                        <th>Description</th>
                        <th>Montant</th>
                        <th>Date de creation</th>
                        <th>Promotion</th>
                        <th>Faculte</th>
                        <th>Annee</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    //INCLUSION LE FICHIER CONNEXION A LA BD
                    //SELECTION DES TOUTES LES LIGNES DE LA RABLE annee
                    $aff = $con->query('SELECT * FROM frais');


                    //PARCOURS LES ENREGISTREMENTS AVEC FETCH
                    while ($donnee = $aff->fetch()) {
                        echo "<tr>";
                        echo "<td>" . $i++. "</td>";?>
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
                        echo 'td'. $donnee['detailfrais'] . '</td>';
                        echo 'td'. $donnee['montantfrais'] . '</td>';
                        echo 'td'. $donnee['datedecreationfrais'] . '</td>';
                        echo 'td'. $donnee['promotion'] . '</td>';
                        echo 'td'. $donnee['faculte'] . '</td>';
                        echo 'td'. $donnee['annee'] . '</td>';
                        echo '</td>';
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>