<?php
session_start();
include_once("connexion.php");

if(isset($_POST['enr'])){
    $annee = htmlspecialchars($_POST['anneeacad']);
    $annee = (int)$annee;
    echo $annee;
    
    if($annee>0){
        $annee_plus = $annee+1;
        $academic = $annee."-".$annee_plus;

        // INSERTION PROPREMENT DITE
        $inserer = $con->prepare('INSERT INTO anneeac(idannee,detailanneea)VALUES(?,?)');
        $inserer->execute(array('',$academic));

        $_SESSION['info']="<div class 'alert alert-succes'> Enregistrement reussie avec succes!</div>";
        header('Location:formAnnee2.php ');

    } else{
        $_SESSION['info']="<div class='alert alert-danger'> Annee academique doit etre numerique de 4 colonnes</div>";
        header('Location:formAnnee2.php');
    }
}
?>