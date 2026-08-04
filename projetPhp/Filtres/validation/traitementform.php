
<!doctype html>
<html lang="fr">
<head>
<meta charset="utf-8">
<link href="../css/style.css" rel="stylesheet">
        <title>Filtres Php</title>
</head>
<body>
<div id="pagewidth" >
            <div id="header"><h1>Filtres Php - Validation de données</h1></div>
            <div id="maincol"><h2>Utilisation des filtres pour sécuriser des données (VALIDATION de données)</h2>
 <h2>Donnée saisie avec ou sans validation  </h2>
   
  <span class="argent">
  <?php  
  // A saisir : EMAIL : toto@orange.fr + toto@orangefr + totoorange.fr
  // A saisir : NOMBRE : 1 + A + dans plage + hors plage 
  //   if(filter_input(INPUT_POST,'txtnombre', FILTER_VALIDATE_INT,array("options" => array("min_range"=>1, "max_range"=>999))))

    
  echo "EMAIL => "  ; 
  if(filter_input(INPUT_POST,'txtemail', FILTER_VALIDATE_EMAIL))
    echo $_REQUEST["txtemail"]. ' <span class=vert>VALIDE</span>';
  else
    echo $_REQUEST["txtemail"].  ' <span class=error>INVALIDE</span>';

  echo "<br />";

  echo "NOMBRE => "  ; 
  //if(filter_input(INPUT_POST,'txtnombre', FILTER_VALIDATE_INT))
     if(filter_input(INPUT_POST,'txtnombre', FILTER_VALIDATE_INT,array("options" => array("min_range"=>1, "max_range"=>999))))
    echo $_REQUEST["txtnombre"]. ' <span class=vert>VALIDE</span>';
  else
    echo $_REQUEST["txtnombre"].  ' <span class=error>INVALIDE</span>';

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
