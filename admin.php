<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <link rel="stylesheet" href="admin.css">
    <title>Document</title>
</head>
<body>
    <?php
        include ('header.php')
    ?>
     

     <h1>Ajouter un livre dans la bibliotheque</h1>
        <form action="traitement_admin.php" method="POST">
            <input type="text" name="titre" placeholder="Titre" require>
            <input type="text" name="auteur" placeholder="Auteur" require>
            <input type="text" name="description" placeholder="Description" require>
            <input type="text" name="maison_edition" placeholder="Maison Edition" require>
            <input type="number" name="nombre_exempliare" placeholder="Nombre Exemplaire" require>
            <input type="submit" value="Soumettre">
        </form>

    <h1>Etat de la base</h1>

    <?php

        $host = "localhost";
        $user = "root";
        $password = "";
        $dbname = "bibliotheque";

        try{
            $conn = new PDO ("mysql:host=$host;dbname=$dbname",$user, $password);
            $conn ->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);

            $affichage = "SELECT * FROM livres";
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
               
                    while ($ligne = $retour->fetch()){
                         echo "<tr>";
                            echo "<td>".htmlspecialchars($ligne['titre'])."</td>";
                            echo "<td>".htmlspecialchars($ligne['auteur'])."</td>";
                            echo "<td>".htmlspecialchars($ligne['description'])."</td>";
                            echo "<td>".htmlspecialchars($ligne['maison_edition'])."</td>";
                            echo "<td>".htmlspecialchars($ligne['nombre_exemplair'])."</td>";
                            echo "<td>";
                                echo '<form method="post" action="traitement_supp.php">';
                                echo '<input type="hidden" name="titre" value="' . htmlspecialchars($ligne['titre']) . '">';
                                echo '<input type="submit" value="Supprimer">';
                                echo '</form>';
                            echo "</td>";

                         echo "</tr>";
                    }
                

            echo "</table>";

        }catch(PDOEXVEPTION $erreur){
            echo "ERREUR : ".$erreur->getMessage();
        }

    ?>

     <h1>Ajouter un livre dans la bibliotheque</h1>
        <form action="traitement_supp.php" method="POST">
            <input type="text" name="titre" placeholder="Titre" require>
            <input type="submit" value="Supprimer">
        </form>

    
    

    <?php include('footer.php') ?>
</body>
</html>