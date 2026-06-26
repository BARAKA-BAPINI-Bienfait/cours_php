<?php 
session_start();
// Activation des erreurs pour le débogage
ini_set('display_errors', 1);
error_reporting(E_ALL);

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
                <h4 class="modal-title" id="exampleModalLabel">Insérer Frais</h4>
            </div>
            <div class="modal-body">
                <form action="#" method="post">
                    <div class="form-group">
                        <label class="control-label">Description :</label>
                        <input class="form-control" type="text" name="detailfrais" placeholder="A..." required id="detailfrais">
                        
                        <label class="control-label">Montant: </label>
                        <input type="text" class="form-control" name="montantfrais" required id="montantfrais" placeholder="somme">
                        
                        <label class="control-label">Post-nom: </label>
                        <input type="text" class="form-control" name="postnomagent" required id="postnomagent">
                        
                        <label class="control-label">Date de création: </label>
                        <input type="datetime-local" class="form-control" name="datecreationfrais" required id="datecreationfrais"></br>
                        
                        <label>Promotion :</label>
                        <select name="idpromotion" class="form-control">
                            <option value="">Aucune promotion sélectionnée</option>
                            <?php
                            $promotion = $con->prepare('SELECT * FROM promotion');
                            $promotion->execute();
                            // Correction ici : assignation de $donnee
                            while($donnee = $promotion->fetch()){
                            ?>
                                <option value="<?= $donnee['id'] ?>"><?= htmlspecialchars($donnee['promotion']) ?></option>
                            <?php }
                            $promotion->closeCursor();?>
                        </select></br>

                        <label>Faculté :</label>
                        <select name="idfac" class="form-control">
                            <option value="">Aucune faculté sélectionnée</option>
                            <?php
                            $faculte = $con->prepare('SELECT * FROM faculte');
                            $faculte->execute();
                            while($donnee = $faculte->fetch()){
                            ?>
                                <option value="<?= $donnee['id'] ?>"><?= htmlspecialchars($donnee['siglefac']) ?></option>
                            <?php }
                            $faculte->closeCursor();
                            ?>
                        </select></br>

                        <label>Année Académique :</label>
                        <select name="idannee" class="form-control">
                            <option value="">Aucune année sélectionnée</option>
                            <?php
                            $annee = $con->prepare('SELECT * FROM anneeac');
                            $annee->execute();
                            while($donnee = $annee->fetch()){
                            ?>
                                <option value="<?= $donnee['id'] ?>"><?= htmlspecialchars($donnee['detailannee']) ?></option>
                            <?php }
                            $annee->closeCursor();
                            ?>
                        </select>
                        <hr />
                        <input class="btn btn-success" type="submit" id="enr" name="enr" value="Enregistrer">
                        <input class="btn btn-warning" type="reset" id="annuler" name="annuler" value="Annuler">
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Fermer</button>
            </div>
        </div>
    </div>
</div>

<div class="container">
    <?php
    if (isset($_SESSION['info'])) {
        echo "<div class='alert alert-info' id='info'>" . $_SESSION['info'] . "</div>";
        unset($_SESSION['info']); // Nettoyer le message après affichage
    }
    ?>
    <div id="aff">
        <button type="button" class="mt-2 mb-2 btn btn-primary" data-toggle="modal" data-target="#myModal">
            Nouvelle entrée
        </button>
        <table class="table table-striped table-condensed table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th><input type="checkbox"></th>
                    <th>Opération</th>
                    <th>Description</th>
                    <th>Montant</th>
                    <th>Date de création</th>
                    <th>Promotion</th>
                    <th>Faculté</th>
                    <th>Année</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $aff = $con->query('SELECT * FROM frais');
                $i = 1; // Initialisation du compteur

                while ($donnee = $aff->fetch()) {
                    echo "<tr>";
                    echo "<td>" . $i++ . "</td>";
                    ?>
                    <td><input type="checkbox"></td>
                    <td>
                        <div class="dropdown">
                            <button class="btn btn-default btn-xs dropdown-toggle" type="button" data-toggle="dropdown">
                                <i class="fa fa-bars"></i><span class="caret"></span>
                            </button>
                            <ul class="dropdown-menu">
                                <li><a href="#">Modifier</a></li>
                                <li><a href="#">Supprimer</a></li>
                            </ul>
                        </div>
                    </td>
                    <?php
                    // Correction des balises <td> manquantes
                    echo '<td>' . htmlspecialchars($donnee['detailfrais']) . '</td>';
                    echo '<td>' . htmlspecialchars($donnee['montantfrais']) . '</td>';
                    echo '<td>' . htmlspecialchars($donnee['datedecreationfrais']) . '</td>';
                    echo '<td>' . htmlspecialchars($donnee['promotion']) . '</td>';
                    echo '<td>' . htmlspecialchars($donnee['faculte']) . '</td>';
                    echo '<td>' . htmlspecialchars($donnee['annee']) . '</td>';
                    echo "</tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>
