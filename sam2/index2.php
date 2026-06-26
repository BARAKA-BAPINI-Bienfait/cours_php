<?php
session_start();
if(isset($_SESSION['acces'])){
    //Inclusion de la partie superieure de la page
    include "entete.php";
    //inclusion de menus
    echo "<div> Connecte depuis <b>";
    echo $_SESSION['heurcon'];
    echo"</b></div>";
    //1. LA DECLARATION DE VARIABLE EN PHP
    $age=18;  $nom="Baraka Bapini";  $taille=1.40;  $satisfaction=true;
    //UNE CONDITION
    if($satisfaction){
        $sat="satisfait";
    }else{
        $sat="Insatisfait";
    }
    //Concatenation
    $resultat="je suis ".$nom.", j'ai ".$age."ans et ma taille de".$taille."m et je suis ".$sat;
    echo $resultat;
    echo "<br/>";    echo"<mark>";    echo $age;//AFFICHAGE DU CONTENU DE LA VARIABLE
    echo"</mark>";
    //inclusion de pied
    include "pied.php";
}
else{
    header('location:login.php');
}
?>

