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
            <div id="maincol"><h2>Parade aux injections SQL : RECHERCHE de produits</h2>
            <form action=recherchetraitementform.php method=post>  
	Recherche produit : <input type=text name=txtproduit>  
	<p>
	<input type=submit value=Valider />
	<input type=reset value=Effacer />
</p>
</form>
           </div>
             <div id="leftcol">
          <a href="../index.php">Accueil</a>
          <br />
          <a href="../authentification/authentificationform.php">Inj SQL (Accès back office) : Login - Mdp</a>
          <br />
           <a href="rechercheform.php">Inj SQL (Liste login-mdp) : Recherche</a>
          <br />

            </div>
            

        </div>
    </body>
</html>