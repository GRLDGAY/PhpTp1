<?php
session_start();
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
            <div id="header"><h1>Librairie PDO - BD</h1></div>
            <div id="maincol"><h2>Parade aux injections SQL : LOGIN - MDP <br />L'identification a réussie</h2>
 <h2>Bienvenue <span class="argent italique"><?php  echo $_SESSION["login"];?></span></h2>
 <?php
unset($_SESSION['login']);

 ?>
            </div>
             <div id="leftcol">
          <a href="../index.php">Accueil</a>
          <br />
          <a href="authentificationform.php">Injections SQL (Accès back office) : Login - Mdp</a>
          <br />
           <a href="../recherchebasecompte/rechercheform.php">Injections SQL (Liste login-mdp) : Recherche</a>
          <br />

            </div>
            

        </div>
    </body>
</html>
