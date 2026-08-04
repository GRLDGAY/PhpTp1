
<!doctype html>
<html lang="fr">
<head>
<meta charset="utf-8">
<link href="../css/style.css" rel="stylesheet">
        <title>Filtres Php</title>
</head>
<body>
<div id="pagewidth" >
            <div id="header"><h1>Filtres Php - Nettoyage de données</h1></div>
            <div id="maincol"><h2>Utilisation des filtres pour sécuriser des données (NETTOYAGE de données)</h2>
 <h2>Donnée saisie avec ou sans nettoyage  </h2>
   <span class=vert>Sans nettoyage : </span>
  <span class="argent">
  <?php  
  // A saisir : STRING : <p class=italique>Welcome <b>to</b> <span class=souligne>lesite</span></p>
  // A saisir : URL : https://www.pl u ù s ç 2 net.com 
  // Supprime tous les caractères (espace cedille) sauf les lettres, chiffres et $-_.+!*'(),{}|\\^~[]`<>#%";/?:@&= 
  //  Sans nettoyage :
     echo  "STRING => " . $_REQUEST["txtstring"];
     echo  "URL => " . $_REQUEST["txturl"];
?>
</span>
 <p></p><span class=vert> Avec nettoyage : </span><br />
    <span class="argent">
 <?php
 // Avec nettoyage 
      echo  "STRING => " . filter_input(INPUT_POST,'txtstring', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
      echo "<br />";
      echo "URL => " . filter_input(INPUT_POST,'txturl', FILTER_SANITIZE_URL); 
  ?>
  </span>
            </div>
             <div id="leftcol">
          <a href="index.html">Accueil</a>
          <br />
        
            </div>
            

        </div>
    </body>
</html>
