<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>login</title>
</head>

<body>
    <h3>CONNEXION NOM</h3>
    <form action="" method="post">
        <label for="">Nom</label>
        <input type="text" name="nom" placeholder="tapez le nom" required focus></br>
        <label for="">Post nom</label>
        <input type="text" name="postnom" placeholder="tapez le postnom" required focus></br>
        <?php
        if (isset($_GET['attent'])) {
            echo "<div style='color:red'>Tentative de connexion non autorisee</div>";
        }
        ?>
        <input type="submit" value="Envoyer" name="click">
    </form>
    <?php

    // connexion a la base de donnee
    try { // <-- Ajout de l'accolade ouvrante manquante
        $basededonnee = new PDO('mysql:host=localhost; dbname=session1;charset=utf8', "root", ""); // <-- Ajout de guillemets autour de 'mysql...' et des paramètres user/password
    } catch (Exception $a) {
        die('Erreur: ' . $a->getMessage()); // <-- Correction de la syntaxe de la chaîne de caractères
    }

    // requette
    if (isset($_POST['click'])) { // <-- Ajout de l'accolade ouvrante pour englober tout le bloc logique
        $nom = htmlspecialchars($_POST['nom']);
        $post = htmlspecialchars($_POST['postnom']);

        if (!empty($_POST['nom']) and !empty($_POST['postnom'])) { // <-- Ajout des accolades pour que le bloc entier soit conditionnel
            $requet = $basededonnee->prepare('INSERT INTO nompost (nom, postnom) VALUES (:nom, :postnom)'); // <-- Ajout de guillemets autour de la requête SQL et correction du placeholder :postnom
            $requet->execute([
                'nom' => $nom,
                'postnom' => $post // <-- Correction de la clé de tableau (ajout de l'apostrophe ouvrante)
            ]);

            $_SESSION['nom'] = $nom;
            $_SESSION['postnom'] = $post;
            header('location: index.php'); // <-- Ajout de guillemets autour de l'URL
            exit();
        }
        header('location:login.php?attent');
    }
    ?>
</body>

</html>