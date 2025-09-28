<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="livresDisponibles.css">
    <title>Document</title>
</head>
<body>

    <?php include('header.php'); ?>

    <?php
        session_start();
        if(isset($_SESSION['idLec'])){
            echo "Bienvenu sur votre espace personnel M. ".$_SESSION['nom']." ".$_SESSION['prenom']."<br>";
        }else{
            echo "Erreur de connexion";
        }

    ?>

    <h1 class="livre">
        Voici les livres disponibles dans notre bibliotheque 
    </h1>
    
    <?php

        $host = "localhost";
        $user = "root";
        $password = "";
        $db = "bibliotheque";

        try{

            $conn = new PDO("mysql:host=$host;dbname=$db",$user, $password);
            $conn ->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);

            $dispo = "SELECT auteur, titre, id FROM livres  ";
            $retour = $conn->prepare($dispo);
            $retour ->execute();

            $result = $retour->fetchAll(PDO::FETCH_ASSOC);


            foreach ($result as $row) {
        echo "Auteur : " . htmlspecialchars($row['auteur']) . " - Titre : " . htmlspecialchars($row['titre']) ;
        echo '<form method="POST" action="livresDispotrt.php">';
        echo '<input type="hidden" name="id" value="' . htmlspecialchars($row['id']) . '">';
        echo '<input type="hidden" name="id_lect" value"$id_lecteur">';
        echo ' <input type="submit" value="Add WishListe"><br>';
        echo "</form>";

    }

        }catch(PDOException $erreur){
            echo "ERREUR : ".$erreur->getMessage();
        }

    ?>

</body>
</html>