<?php

    session_start();


    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $email = $_POST['email'];
    $pass = $_POST['password'];


    $host = "localhost";
    $user = "root";
    $password = "";
    $db = "bibliotheque";

    try{
        $conn = new PDO("mysql:host=$host;dbname=$db",$user, $password);
        $conn->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);

        $verif = "SELECT email FROM lecteur";
        $retour = $conn->prepare($verif);
        $retour->execute();

        $ver = $retour->fetchAll(PDO::FETCH_ASSOC);

        $restart = true;
        while ($restart){
            $restart = false;
            foreach($ver as $ve){

                if($ve ===$email){
                    while($ve ===$email){
                        echo "Le mail existe dans notre base";
                        $restart = true; // signaler qu’on doit recommencer
                        break; 
                    }
            
                }
        }
       
                
        }

                $inscr = "INSERT INTO lecteur(nom,prenom,email,password) VALUES(:nom,:prenom,:email,:pass)";
                $retour = $conn->prepare($inscr);

                $retour -> bindParam(':nom', $nom);
                $retour -> bindParam(':prenom', $prenom);
                $retour -> bindParam(':email', $email);
                $retour -> bindParam(':pass', $pass);
                $retour->execute();

                //Enregistrement du dernier ID
                $idLect = $conn->lastInsertId();

         

                //Stockage pour recuperer : 
                $_SESSION['idLec']= $idLect;
                $_SESSION['nom']= $nom;
                $_SESSION['prenom']= $prenom;
                $_SESSION['email']= $email;

        
    }catch(PDOEXCEPTION $erreur){
        echo "ERREUR : ".$erreur->getMessage();
    }

    header('Location: livresDisponibles.php');
    exit;

?>