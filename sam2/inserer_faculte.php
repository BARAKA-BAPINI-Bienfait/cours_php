<?php
session_start();
include_once "connexion.php";

if(isset($_POST['enr'])){
    $pro = $_POST['promotion'];
    if(!empty($_POST['promotion'])){
        $inserer = $con->prepare('INSERT INTO promotion(idpromotion,promotion)VALUES(?,?)');
        $inserer->execute(array('',$pro));
        
        header('location:formPromotion.php');
    }
}
$inserer->closeCursor();

?>