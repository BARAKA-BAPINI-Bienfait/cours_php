<nav class="navbar navbar-expand-lg nav-dark ">
    <ul>
        <li><a href="#">Accueil</a></li>
        <li><a href="contact.php">Contact</a></li>
        <li><a href="apropos.php">Apropos</a></li>
        <li><a href="login.php">Connexion</a></li>
        <?php
        if(isset($_SESSION['access'])){
            echo "<li><a href='deconnexion.php'>Deconnnexion</a></li>";
        }else{
            echo "<li><a href='deconnexion.php'>Deconnexion</a></li>";
        }
        ?>
        <li><a href="login.php">Connexion</a></li>
    </ul>
</nav>