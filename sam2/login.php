<link rel="stylesheet" href="style.css">
<?php include_once "entete.php";?>
<div class="container">
    <fieldset><legend class="g">Gerer la connexion</legend>
        <form action="seconnect.php" method="post" enctype="multipart/form-data">
            <?php
                if(isset($_GET['error'])){
                    echo "<div style='color:red'>
                    Tentative de connexion non autorisee</div>";
                }
                if(isset($_GET['attent'])){
                    echo "<div style='color:red'>
                    Tentative de connexion non autorisee</div>";
                }
                if(isset($_GET['echec'])){
                    echo "<div style='color:red'>
                    Login mot de passe errone</div>";
                }
            ?>
            <div class="inputgrand">
                <input type="text" name="login" size="30" placeholder="VOTRE LOGIN" required></br>
                <input type="password" name="motpass" size="30" id="psw" placeholder="MOT DE PASSE" required ></br>
                <input type="submit" class="in2" value="Connexion" name="connexion" id="con" >
                <input type="reset" class="in1" name="annuler" id="an" value="Annuler">
            </div>
        </form>
    </fieldset>
</div>
<div class="container">
    <?php include_once "pied.php"; ?>
</div>


