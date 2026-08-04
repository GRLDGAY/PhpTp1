<?php
session_start();

if (isset($_SESSION["login"])==false) 
{
 $_SESSION["erreur"]="Erreur";
  header("Location:03hashageauthentificationform.php"); 
}	
?>
<!doctype html>
<html lang="fr">
<head>
<meta charset="utf-8">
<link href="../css/style.css" rel="stylesheet">
        <title>Librairie PDO - BD</title>
</head>
<body>
<div id="pagewidth" >
            <div id="header"><h1>HASHAGE - BD</h1></div>
            <div id="maincol"><h2>Sécurité des mots de passe - Authentification</h2>
 <h2>Bienvenue <span class="argent italique"><?php  echo $_SESSION["login"];?></span></h2>

<?php
if (isset($_SESSION["infomdpmodif"])==true) 
{
echo  "<h2><u>" . $_SESSION["infomdpmodif"] . "</u></h2>";
}	
?>


  <h2>Modification du mot de passe</h2>
<form action=06hashageauthentificationmodificationmdp.php method=post>  

  Nouveau mot de passe : <input type=password name=txtmdp> 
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
