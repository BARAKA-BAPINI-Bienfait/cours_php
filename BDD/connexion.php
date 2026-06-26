<?php
try {
        $con = new PDO('mysql:host=localhost;dbname=payement;charset=utf8', 'root', '');
} 
catch (Exception $e) {
        die('Echec de la connexion : ' . $e->getMessage());
    }

?>