
<!doctype html>
<html lang="fr">
<head>
<meta charset="utf-8">
<link href="../css/style.css" rel="stylesheet">
        <title>HASHAGE - BD</title>
</head>
<body>
<div id="pagewidth" >
            <div id="header"><h1>HASHAGE - BD</h1></div>
            <div id="maincol"><h2>Sécurité des mots de passe - Création d'un user</h2>
            <form action=02hashagecreationuserinsert.php method=post>  
	Login : <input type=text name=txtnom>  
	<br />
	Mot de passe : <input type=password name=txtmdp> 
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