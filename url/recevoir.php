<?php
if(isset($_GET['age'])){/*verification de parametre dans l'url*/
$transtype = (int)$_GET['age'];

//transitypage en phph converti le conen a nomerique
if($transtype>0){
    echo "<mark>" .$transtype. "</mark><br>";
    echo $_GET['age'];
}
}
else {
    header('Location:envoyer.php');//redirection de l'utilisateur
}
