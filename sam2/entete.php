<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="bootstrap-3.3.7/css/bootstrap.min.css">
    <link rel="stylesheet" href="">
    <title>Shalom university</title>
</head>

<body>
    <header>
        <nav class="navbar navbar-inverse">
            <div class="container-fluid">
                <div class="navbar-header">
                    <button type="button" class="navbar-toggle collapsed" data-toggle="collapsed" data-target="#bs-example-navbar-collapse-1" aria-expanded="false">
                        <span class="sr-only">Toggle navigation</span>
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                    </button>
                    <a class="navbar-brand" href="">SHALOM</a>
                </div>
                <div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
                    <ul class="nav navbar-nav">
                        <li><a href="#">Home</a></li>
                        <li><a href="#">Apropos</a></li>
                        <?php
                        if(isset($_SESSION['acces'])){
                        ?>
                        <li><a href="#">Contact</a></li>
                        <li class="dropdown">
                            <a class="dropdown-toggle" data-toggle="dropdown" role="button"
                                aria-haspopup="true"
                                aria-expanded="false" href="#">Configuration <span class="caret"></span></a>
                            <ul class="dropdown-menu">
                                <li><a href="formAnnee2.php">Annee</a></li>
                                <li><a href="formPromotion.php">Promotion</a></li>
                                <li><a href="formFaculte.php">Faculte</a></li>
                                <li><a href="formFrais2.php">Frais</a></li>
                                <li><a href="formAgent.php">Agent</a></li>
                                <li><a href="formEtudiant.php">Etudiant</a></li>
                            </ul>
                        </li>
                        <li class="dropdown">
                            <a class="dropdown-toggle" data-toggle="dropdown" role="button"
                                aria-haspopup="true"
                                aria-expanded="false" href="#">Operation<span class="caret"></span></a>
                            <ul class="dropdown-menu">
                                <li><a href="#">Inscription</a></li>
                                <li><a href="#">Payement</a></li>
                            </ul>
                        </li>
                        <li class="dropdown">
                            <a class="dropdown-toggle" data-toggle="dropdown" role="button"
                                aria-haspopup="true"
                                aria-expanded="false" href="#">Profile<span class="caret"></span></a>
                            <ul class="dropdown-menu">
                                <li><a href="#">Information</a></li>
                                <li><a href="#">Modifier mot de passe</a></li>
                                <li role="separator" class="divider"></li>
                                <li><a href="deconnexion.php">Deconnexion</a></li>
                            </ul>
                        </li>
                    </ul>
                    <form action="" class="navbar-form navbar-left">
                        <div class="form-group">
                            <input type="text" class="form-control" placeholder="search">
                        </div>
                        <button type="submit" class="btn btn-outline-primary">Envoyer</button>
                    </form>
                    <?php }else{
                        ?>
                        <a href="login.php"><button type="button" class="btn btn-primary navbar-btn">Login</button></a>
                    <?php } ?>
                </div>
            </div>
        </nav>
    </header>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
    <script src="bootstrap-3.3.7/js/bootstrap.js"></script>
    