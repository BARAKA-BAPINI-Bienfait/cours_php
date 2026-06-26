<form action="seconnect.php" method="post" enctype="multipart/form-data">
    <input type="text" name="login" placeholder="VOTRE LOGIN" required></br>
    <input type="password" name="motpass" id="psw" placeholder="MOT DE PASSE" required></br>
    <?php
    if(isset($_GET['attent'])){
        echo "<div style='color:red'>
        Tentative de connexion non autorisee</div>";
    }
    if(isset($_GET['echec'])){
        echo "<div style='color:red'>
        Login mot de passe errone</div>";
    }
    ?>
    <input type="reset" name="annuler" id="an" value="Annuler">
    <input type="submit" value="Connexion" name="connexion" id="con">

</form>
