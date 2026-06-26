<head>
    <link rel="stylesheet" href="bootstrap-3.3.7/css/bootstrap.css">
</head>
<a href="#infos" class="list-group-item" data-toggle="modal">Tigre de Sibérie
    <span class="badge">120</span>
</a>
<div class="modal fade" id="infos" role="dialog" arialabelledby="modalTitre" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal"aria-hidden="true">x</button>
                <h4 id="modalTitre" class="modal-title">Annee</h4>
            </div>
            <div class="modal-body">
                <form action=""method="">
            <label for="an">Annee Academique</label>
            <input type="text" name="anneeacad" 
            placeholder="Ex: 2020-2021"required autofocus id="an"/><hr>
            <input type="submit" id="enr"name="enr" value="enregistrer"/>
            <input type="reset" id="annuel"name="annuel" value="Annuler"/>
        </form>
            </div>
        </div>
    </div>
</div>


    <div>
        <form action=""method="">
            <label for="an">Annee Academique</label>
            <input type="text" name="anneeacad" 
            placeholder="Ex: 2020-2021"required autofocus id="an"/><hr>
            <input type="submit" id="enr"name="enr" value="enregistrer"/>
            <input type="reset" id="annuel"name="annuel" value="Annuler"/>
        </form>
    </div>
    <div id="aff">
        <table>
            <thead>
                <tr>
                    <th>ID</th> <th>Annee Acade</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                //INCLUSION LE FICHIER CONNEXION A LA BD
                include_once "connexion.php";
                //Selection de toutes les lignes de la table annee
                $aff=$con->query("SELECT * FROM anneeac");

                //PARCOURIR LES ENREGISTREMENTS AVEC FETCH()
                while($data=$aff->fetch()){
                    echo"<tr>";
                    echo "<td>".$data['idannee']."</td>";
                    echo "<td>".$data['detailannee']."</td>";
                    echo "</tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
<script src="bootstrap-3.3.7/js/jquery-3.3.1.js"></script>
<script src="bootstrap-3.3.7/js/bootstrap.js"></script>
