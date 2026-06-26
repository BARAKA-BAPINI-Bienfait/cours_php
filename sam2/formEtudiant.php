<?php session_start();
include_once "connexion.php";
include_once "entete.php";
?>

<div class="col-xs-12"></div>
<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="close">
                    <span aria-hidden="true">&times;</span>
                </button>
                <h4 class="modal-title" id="exampleModalLabel">Inserer Etudiant</h4>
            </div>
            <div class="modal-body">
                <form action="#" method="post" enctype="multipart/form-data">
                    <div class="form-group">
                        <label for="" class="control-label">Matricule :</label>
                        <input class="form-control" type="text" name="matriculeetudiant" placeholder="A..." required focus id="matriculeetudiant">
                        <label for="" class="control-label">Nom: </label>
                        <input type="text" class="form-control" name="nometudiant" required id="nometudiant">
                        <label for="" class="control-label">Post-nom: </label>
                        <input type="text" class="form-control" name="postnometudiant" required id="postnometudiant">
                        <label for="" class="control-label">Genre: </label></br>
                        <input type="radio" name="genreetudiant" required id="M"><label for="M" checked>Masculin</label>
                        <input type="radio" name="genreetudiant" required id="F"><label for="F" checked>Feminin</label>
                        <select name="" id="" class="form-control">
                            <option value="">Etat civil</option>
                            <option value="">Celibataire</option>
                            <option value="">Marie</option>
                            <option value="">Divorce</option>
                        </select>
                        <label for="" class="control-label">Date de naissance: </label>
                        <input type="date" class="form-control" name="datenaissetudiant" required id="datenaissetudiant">
                        <label for="" class="control-label">Mot de passe: </label>
                        <input type="password" class="form-control" name="secretetudiant" required id="secretetudiant">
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
    <div class="col-xs-12">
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
                        <th>Operations</th>
                        <th>Matricule</th>
                        <th>Nom</th>
                        <th>Post nom</th>
                        <th>Genre</th>
                        <th>Etat civil</th>
                        <th>Date de naissance</th>
                        <th>Photo</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    //INCLUSION LE FICHIER CONNEXION A LA BD
                    //SELECTION DES TOUTES LES LIGNES DE LA RABLE annee
                    $aff = $con->query('SELECT * FROM etudiant');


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
                        echo 'td'. $donnee['matriculeetudiant'] . '</td>';
                        echo 'td'. $donnee['nometudiant'] . '</td>';
                        echo 'td'. $donnee['postnometudiant'] . '</td>';
                        echo 'td'. $donnee['genreetudiant'] . '</td>';
                        echo 'td'. $donnee['etatciviletudiant'] . '</td>';
                        echo 'td'. $donnee['datenaissetudiant'] . '</td>';
                        echo 'td'. $donnee['photoetudiant'] . '</td>';
                        echo '</tr>';
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>