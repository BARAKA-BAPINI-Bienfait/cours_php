<?php
include_once "connexion.php";
if(isset($_POST['enr'])){

}else{
    header('location:formAgent.php');
}
$mat=isset($_POST['matriculeagent'])?htmlspecialchars($_POST['matriculeagent']):Null;
$nom=isset($_POST['nomagent'])?htmlspecialchars($_POST['nomagent']):Null;
$post=isset($_POST['postnomagent'])?htmlspecialchars($_POST['postnomagent']):Null;
$civ=isset($_POST['civiliteagent'])?htmlspecialchars($_POST['civiliteagent']):Null;
$nel=isset($_POST['datenaissagent'])?htmlspecialchars($_POST['datenaissagent']):Null;


//TRAITEMENT PHOTO
//1.recuperation du nom du fichier envoyer
$infophoto=pathinfo($_FILES['photoagent']['name']);
//2.extraction de l'extension dans le fichier
$ext_envo=strtolower($infophoto['extension']);
//3.verification de l'extension dans le tableau
$ext_autorise=array('png','jpg','jpeg','gif');
if(in_array($ext_envo,$ext_autorise)){
    //CREATION DOSSIER SSI N'EXISTE PAS
    $dossier='image_agent';
    if(is_dir($dossier)){
        $nomphoto=basename($mat."_".rand(1,1000).".".$ext_envo);
        //ACCEPTATION STOCKAGE PHOTO
        move_uploaded_file($_FILES['photoagent']['tmp_name'] ,$dossier.'/'.basename($mat."_".rand(1,1000).".".$ext_envo)); 
    }else{
        mkdir($dossier,0777);
        $nomphoto=basename($mat."_".rand(1,1000).".".$ext_envo);
        move_uploaded_file($_FILES['photoagent']['tmp_name'] ,$dossier.'/'.basename($mat."_".rand(1,1000).".".$ext_envo)); 
        //ACCEPTATION STOCKAGE PHOTO
    }
}
else{
    header('location:formAgent.php?Erreurimage');
}
$pho=empty($nomphoto)?"nomimage.jpg":$nomphoto;
$sec=htmlspecialchars($_POST['secretagent']);
$inserer_agent = $con->prepare('INSERT INTO agent(matriculeagent, nomagent, postnomagent, civiliteagent, datenaissagent, photoagent, secretagent) 
VALUES (?,?,?,?,?,?,?)');
$inserer_agent->execute(array($mat,$nom,$post,$civ,$nel,$pho,$sec));
header('location:formAgent.php');



?>


