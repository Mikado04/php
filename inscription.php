<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="inscription.css">
    <title>Document</title>
</head>
<body>

    <?php include('header.php'); ?>


    <div class="inscription_container">
        <div class="inscription">
            <form action="traitment_inscri.php" method="POST">
                <div class="nom">
                
                    <input type="text" id="nom" name="nom" placeholder="Votre nom :">
                </div>
                <div class="prenom">
                
                    <input type="text" id="prenom" name="prenom" placeholder="Votre prénom :">
                </div>
                <div class="mail">
                
                    <input type="email" id="email" name="email" placeholder="mail@gmail.com :">
                </div>
                <div class="pass">
                
                    <input type="password" id="nom" name="password" placeholder="Password :">
                </div>
                <input type="submit" value="M'inscrire" class="header_btn">
            </form>
        </div>
    </div>
    
</body>
</html>