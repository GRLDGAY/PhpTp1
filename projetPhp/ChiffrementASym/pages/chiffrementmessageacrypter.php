
<!doctype html>
<html lang="fr">
<head>
<meta charset="utf-8">
<link href="../css/style.css" rel="stylesheet">
        <title>CHIFFREMENT ASYMETRIQUE</title>
</head>
<body>
<div id="pagewidth" >
            <div id="header"><h1>CHIFFREMENT ASYMETRIQUE</h1></div>
               <div id="maincol">
                <h2>Chiffrement d'un texte avec une clé publique & une clé privée</h2>
                <p>Saisissez le message à crypter</p>
               
            <form action=chiffrementmessage.php method=post>  
     Message : <input type="text" name="monmessage" size=30 value="<?php echo "le message à crypter"; ?>">
	<p>
	<input type=submit value=Valider />
	<input type=reset value=Effacer />
</p>

</form>
        </div>
             <div id="leftcol">
         <?php require('menu.htm');?>
            </div>
        </div>
    </body>
</html>