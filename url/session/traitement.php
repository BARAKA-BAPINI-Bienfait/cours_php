<?php
session_start();
if(isset($_POST['username']) & isset($_POST['passsword'])){
    $nom = $_POST['username'];
    $pass = $_POST['password'];
    if($nom=='bapini' and $pass==12345){

    // creation d'une session
    $_SESSION['user']= $nom;

    // on se redirige vers autre page
    header('Location: dashboard.php');
    exit();
    }
    else{
        echo "Indentificateurs incorrects";
    }
}
?>