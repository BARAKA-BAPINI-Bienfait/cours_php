<?php
include_once "connexion.php";
$idagent = htmlspecialchars($_GET['idagent']);
$requet= $con->prepare('SELECT * FROM agent WHERE idagent=?');
$requet->execute([$idagent]);
$coord=[];
while($ligne=$requet->fetch()){
    $coord=$ligne;
    echo '<pre>';
    echo print_r($coord);
    echo '</pre>';
}
$requet->closeCursor();
?>
<form action="modifier.php" method="post" enctype="multipart/form-data">
    <label for="">Matricule :</label>
    <input type="text" name="matriculeagent" id="matriculeagent" value="<? $coord['matriculeagent']?>">
    <label for="">Nom :</label>
    <input type="text" name="nomagent" id="nomagent" value="<? $coord['nomagent']?>">
    <label for="">Post nom :</label>
    <input type="text" name="postnomagent" id="postnomagent" value="<? $coord['postnomagent']?>">
    <label for="">Civilite:</label>
    <select name="" id="">
        <option value="">Selectionner Civilite</option>
        <option value="" selected><? $coord['nomagent']?></option>
        <option value="">Celibataire</option>
        <option value="">Marie</option>
        <option value="">Divorce</option>
    </select>
    <label for="">Date de naissance :</label>
    <input type="datetime" name="datenaissagent" id="idagent" value="<? $coord['datenaissagent']?>">
    <label for="">Photo :</label>
    <input type="file" name="photoagent" id="photoagent" value="<? $coord['photoagent']?>">
    <input name="enr" type="submit" id="enr" value="Modifier">
    <input name="enr" type="reset" id="enr" value="Annuler">
</form>
<?php
$mat=isset($_POST['matriculeagent'])?htmlspecialchars($_POST['matriculeagent']):Null;
$nom=isset($_POST['nomagent'])?htmlspecialchars($_POST['nomagent']):Null;
$post=isset($_POST['postnomagent'])?htmlspecialchars($_POST['postnomagent']):Null;
$civ=isset($_POST['civiliteagent'])?htmlspecialchars($_POST['civiliteagent']):Null;
$nel=isset($_POST['datenaissagent'])?htmlspecialchars($_POST['datenaissagent']):Null;


//TRAITEMENT PHOTO
//1.recuperation du nom du fichier envoyer
//$infophoto=pathinfo($_FILES['photoagent']['name']);
//2.extraction de l'extension dans le fichier
//$ext_envo=strtolower($infophoto['extension']);
//3.verification de l'extension dans le tableau
//$ext_autorise=array('png','jpg','jpeg','gif');
//if(in_array($ext_envo,$ext_autorise)){
    //CREATION DOSSIER SSI N'EXISTE PAS
//     $dossier='image_agent';
//     if(is_dir($dossier)){
//         $nomphoto=basename($mat."_".rand(1,1000).".".$ext_envo);
//         //ACCEPTATION STOCKAGE PHOTO
//         move_uploaded_file($_FILES['photoagent']['tmp_name'] ,$dossier.'/'.basename($mat."_".rand(1,1000).".".$ext_envo)); 
//     }else{
//         mkdir($dossier,0777);
//         $nomphoto=basename($mat."_".rand(1,1000).".".$ext_envo);
//         move_uploaded_file($_FILES['photoagent']['tmp_name'] ,$dossier.'/'.basename($mat."_".rand(1,1000).".".$ext_envo)); 
//         //ACCEPTATION STOCKAGE PHOTO
//     }
// }
// $pho=empty($nomphoto)?"nomimage.jpg":$nomphoto;
$con->prepare('UPDATE agent SET idagent=?,matriculeagent=?,nomagent=?,postnomagent=?,civiliteagent=?,datenaissagent=?,photoagent=?,secretagent=? 
WHERE idagent=');
$requet->execute(array(' ',$mat,$nom,$post,$civ,$nel));
