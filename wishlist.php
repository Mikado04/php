<?php



    $donne = $_POST['id'];

    $host = "localhost";
    $user = "root";
    $password = "";
    $db = "bibliotheque";


    try{

            $conn = new PDO("mysql:host=$host;dbname=$db",$user, $password);
            $conn ->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);

            $suppr = ("DELETE FROM ajouter WHERE id_livre =  '$donne'");
            $retour = $conn->prepare($suppr);
            $retour ->execute();


        }catch(PDOException $erreur){
            echo "ERREUR : ".$erreur->getMessage();
        }

        header('Location: maListe.php');
        exit;


    
?>