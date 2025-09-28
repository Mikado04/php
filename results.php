<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        $saisi = strtolower($_POST ['saisi']) ;

        $host = "localhost";
        $user = "root";
        $password = "";
        $d_base = "bibliotheque_db";

       try{
        //Connexion à la base de donnée
        $conn = new PDO("mysql:host=$host;dbname=$d_base", $user, $password);
        $conn->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
        //Récuperation du champs auteur
        $retour_auteur = $conn->prepare("SELECT auteur FROM livres WHERE auteur = '$saisi'");
        $retour_auteur->execute();
        //Conversion du champ auteur en tableau associatif
        $resultat_auteur = $retour_auteur->fetchAll(PDO::FETCH_ASSOC);

        echo "<pre>";
        print_r($resultat_auteur);
        echo "</pre>";
        //Récuperation du champs titre
        $retour_titre = $conn->prepare("SELECT titre FROM livres WHERE titre = '$saisi'");
        $retour_titre->execute();
        //Conversion en tableau assicatif
        $resultat_titre = $retour_titre->fetchALL(PDO::FETCH_ASSOC);

        echo "<pre>";
        print_r($resultat_titre);
        echo "</pre>";


       } catch(PDOException $erreur){
        echo "Erreur". $erreur->getMessage();
       }

        
    ?>
</body>
</html>