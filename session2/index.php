<?php session_start(); 
if(isset($_SESSION['nom']) and isset($_SESSION['postnom'])){
    $nom = htmlspecialchars($_SESSION['nom']);
    $post = htmlspecialchars($_SESSION['postnom']);
    
    echo "<h3> Your are welcome, ".$nom. " ".$post."!</h3>";
}
else{
    //echo "<p>Aucune donnees de la session trouvee </p>";
    header('location:login.php');
    exit();
}
?>
<form action="deconne.php" method="post">
    <button type="submit">SE DECONNECTER</button>
</form>

