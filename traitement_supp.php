<?php

        $donne = $_POST['titre'];

        $host = "localhost";
        $user = "root";
        $password = "";
        $dbname = "bibliotheque";

        try{
            $conn = new PDO ("mysql:host=$host;dbname=$dbname",$user, $password);
            $conn ->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);

            $suppr = ("DELETE FROM livres WHERE titre =  '$donne'");
            $retour = $conn->prepare($suppr);

            $retour ->execute();

        }catch(PDOEXVEPTION $erreur){
            echo "ERREUR : ".$erreur->getMessage();
        }

        header('Location: admin.php');
        exit;

    ?>
