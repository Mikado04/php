<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="details.css">
    <title>Document</title>
</head>
<body>
   
    <?php
     include('header.php');

    $donne = $_POST['id'];
    $host = "localhost";
        $user = "root";
        $password = "";
        $dbname = "bibliotheque";

        try{
            $conn = new PDO ("mysql:host=$host;dbname=$dbname",$user, $password);
            $conn ->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);

            $affichage = "SELECT * FROM livres WHERE id = $donne";
            $retour = $conn->prepare($affichage);

            $retour ->execute();


            echo "<table>";
                echo "<tr>";
                    echo "<th>Titre</th>";
                    echo "<th>Auteur</th>";
                    echo "<th>Desciption</th>";
                    echo "<th>Maison d'edition</th>";
                    echo "<th>Nombre Exemplaire</th>";
                echo "</tr>";

                $ligne = $retour->fetch();
                echo "<tr>";
                    echo "<td>".htmlspecialchars($ligne['titre'])."</td>";
                    echo "<td>".htmlspecialchars($ligne['auteur'])."</td>";
                    echo "<td>".htmlspecialchars($ligne['description'])."</td>";
                    echo "<td>".htmlspecialchars($ligne['maison_edition'])."</td>";
                    echo "<td>".htmlspecialchars($ligne['nombre_exemplair'])."</td>";
                echo "<tr>";
                            

            }catch(PDOEXVEPTION $erreur){
            echo "ERREUR : ".$erreur->getMessage();
        }

    ?>
</body>
</html>