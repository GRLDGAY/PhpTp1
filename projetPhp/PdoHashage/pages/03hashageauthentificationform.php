<?php
session_start();
?>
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
            <div id="maincol"><h2>Sécurité des mots de passe - Authentification</h2>
<?php
              if (isset($_SESSION["infocreationuser"])) 
{
 echo "<h2><span class='argent italique'>".$_SESSION["infocreationuser"]. "</span></h2>";
}
?>

<form action=04hashageauthentificationtraitementconnexion.php method=post>  
  Login : <input type=text name=txtnom>  
  <br />
  Mot de passe : <input type=password name=txtmdp> 
  <p>
  <input type=submit value=Valider />
  <input type=reset value=Effacer />
</p>
</form>
<?php 
if (isset($_SESSION["erreur"])) 
 echo "<h2 class=error>Il faut saisir un login & un mot de passe correct !!!</h2>";
?>

            </div>
             <div id="leftcol">
         <?php require('menu.htm');?>
            </div>
            

        </div>
    </body>
</html>
