<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="index.css">
    <title>Bibliotheque en ligne</title>
</head>
<body>
    
    <?php  include_once('header.php'); ?>
        <div class="bibliotheque">
            <img src="img/image1.jpg" alt="">
        </div>
        
   
    
    <div class="inscri">
        <a href="inscription.php">
            <button type="submit" name="inscription" id="inscri">Inscrivez-vous</button>
        </a>
        
    </div>

    <section >        
        <div class="container">
            <h3>FONCTIONNEMENT BIBLIOTHEQUE</h3>
            <div class="descrip">
                
                <ul>
                    <li>Vous pouvez rechercher votre livre</li>
                    <li>Vous pouvez ajouter des livres a votre liste</li>
                    <li>Vous pouvez supprimer des livres de votre liste</li>
                </ul>
            </div>
            <form method="POST" action="results.php">
                <label for="">Entrer le nom de l'auteur ou son oeuvre que vous rechercher</label>
                <div class="formulaire">
                    <input type="text" class="text" placeholder="Titre ou auteur" name="saisi">
                    <button type="submit">Recherche</button>
                </div>
            </form>
        </div>
    </section>
</body>
</html>