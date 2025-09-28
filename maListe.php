<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="maListe.css">
    <title>Document</title>
</head>
<body>

    <?php include('header.php'); ?>

    <h1 class="livre">
        Voici les livres disponibles dans notre bibliotheque 
    </h1>

    <?php
        session_start();

        $host = "localhost";
        $user = "root";
        $password = "";
        $db = "bibliotheque";

        try{

            $conn = new PDO("mysql:host=$host;dbname=$db",$user, $password);
            $conn ->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);

            $id_list = $conn->prepare("SELECT id_livre FROM ajouter");
            $id_list->execute();
            //Conversion du champ auteur en tableau associatif
            $resultat = $id_list->fetchAll(PDO::FETCH_ASSOC);

            foreach($resultat as $res){
                $id=$res['id_livre'];
                $dispo = "SELECT id, auteur, titre FROM livres WHERE id = '$id'";
                $retour = $conn->prepare($dispo);
                $retour ->execute();

                $result = $retour->fetchAll(PDO::FETCH_ASSOC);


                foreach ($result as $row) {
                    echo "Auteur : " . htmlspecialchars($row['auteur']) . " - Titre : " . htmlspecialchars($row['titre']) ;
                    echo '<form method="POST" action="wishlist.php">';
                    echo '<input type="hidden" name="id" value="'. htmlspecialchars($row['id']).'">';
                    echo '<input type="submit" value="DELETE"><br>';
                    echo "</form>";
                    echo '<form method="POST" action="details.php">';
                    echo '<input type="hidden" name="id" value="'. htmlspecialchars($row['id']).'">';
                     echo '<input type="submit" value="Details"><br>';
                     echo "</form>";

            }
        }
            

        }catch(PDOException $erreur){
            echo "ERREUR : ".$erreur->getMessage();
        }

    ?>
</body>
</html>