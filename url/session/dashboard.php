<?php
session_start();
// protection de la page 
if(isset($_SESSION['user'])){
    header('Location: login.php');
    exit();
}
?>
<h1>Bienvenue <?= $_SESSION['user']; ?></h1>
<a href="lagout.php">Se deconnecter</a>