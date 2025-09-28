<?php

    session_start();

    $id =  $_POST['id'];
    $id_lec = $_SESSION['idLec'];


     $host = "localhost";
        $user = "root";
        $password = "";
        $db = "bibliotheque";

        try{

            $conn = new PDO("mysql:host=$host;dbname=$db",$user, $password);
            $conn ->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);

            $ajout = ("INSERT INTO ajouter(id_livre, id_lecteur) VALUES(:id, :id_lec) ");
            $retour = $conn->prepare($ajout);

            $retour ->bindParam(':id', $id);
            $retour ->bindParam(':id_lec', $id_lec);
            

            $retour ->execute();

         }catch(PDOException $erreur){
            echo "ERREUR : ".$erreur->getMessage();
        }
            $_SESSION['id'] = $id;

      header('Location: livresDisponibles.php');
    exit;
?>

