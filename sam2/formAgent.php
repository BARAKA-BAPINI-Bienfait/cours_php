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
                <h4 class="modal-title" id="exampleModalLabel">Inserer Agent</h4>
            </div>
            <div class="modal-body">
                <form action="inserer_agent.php" method="post" enctype="multipart/form-data">
                    <div class="form-group">
                        <label for="" class="control-label">Matricule :</label>
                        <input class="form-control" type="text" name="matriculeagent" placeholder="A..." required focus id="matriculeagent">
                        <label for="" class="control-label">Nom: </label>
                        <input type="text" class="form-control" name="nomagent" required id="nomagent">
                        <label for="" class="control-label">Post-nom: </label>
                        <input type="text" class="form-control" name="postnomagent" required id="postnomagent">

                        <div class="row">
                            <div class="form-group">
                                 <label for="" class="col-lg-2">Etat: </label></br>
                                <div class="col-lg-7">
                                    <select name="civiliteagent" required id="" class="form-control">
                                        <option value="">Selectionner...</option>
                                        <option value="Celibataire">Celibataire</option>
                                        <option value="Marie">Marie</option>
                                        <option value="Divorce">Divorce</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                       


    
                        <label for="" class="control-label">Date de naissance: </label></br>
                        <input type="date" class="form-control" name="datenaissagent" required id="datenaissagent">
                        <label for="" class="control-label">Mot de passe: </label>
                        <input type="password" class="form-control" name="secretagent" required id="secretagent">
                        <label for="" class="control-label">Photo: </label>
                        <input type="file" class="form-control" name="photoagent" required id="photoagent">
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
                        <th>Matricule</th>
                        <th>Operation</th>
                        <th>Nom</th>
                        <th>Post nom</th>
                        <th>Civilite</th>
                        <th>Date de naissance</th>
                        <th>Photo</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    //INCLUSION LE FICHIER CONNEXION A LA BD
                    //SELECTION DES TOUTES LES LIGNES DE LA RABLE annee
                    $aff = $con->query('SELECT * FROM agent');
                    $i=1;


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
                                    <li><a href="modifier.php?<?= $donnee['idagent']?>">Modifier</a></li>
                                    <li><a href="#">Supprimer</a></li>
                                </ul>
                            </div>
                        </td>
                        <?php
                        echo '<td>'. $donnee['matriculeagent'] . '</td>';
                        echo '<td>'. $donnee['nomagent'] . '</td>';
                        echo '<td>'. $donnee['postnomagent'] . '</td>';
                        echo '<td>'. $donnee['civiliteagent'] . '</td>';
                        echo '<td>'. $donnee['datenaissagent'] . '</td>';?>
                        <td><img width='50px' src=image_agent/<?php echo $donnee['photoagent']?> /></td>
                        <?php
                        echo '</tr>';
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>