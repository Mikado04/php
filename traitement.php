<?php
    $titre = $_POST['titre'];
    $auteur = $_POST['auteur'];
    $descriptions = $_POST['description'];
    $maison = $_POST['maison_edition'];
    $annee = $_POST['nombre_exempliare'];

    $host = "localhost";
    $user = "root";
    $password = "";
    $dbname = "bibliotheque";

    try{
        $conn = new PDO("mysql:host=$host;dbname=$dbname", $user, $password);
        $conn -> setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);

        $insertion = "INSERT INTO livres(titre,auteur,description,maison_edition,nombre_exemplair)VALUES(:titre,:auteur,:descriptions,:maison,:annee)";
        $retour = $conn->prepare($insertion);

        $retour ->bindParam(':titre', $titre);
        $retour ->bindParam(':auteur', $auteur);
        $retour ->bindParam(':descriptions', $descriptions);
        $retour ->bindParam(':maison', $maison);
        $retour ->bindParam(':annee', $annee);
        $retour ->execute();


    }catch(PDOEXCEPTION $erreur){
        echo "ERREUR : ".$erreur->getMessage();
    }

    header('Location: admin.php');
    exit;

?>