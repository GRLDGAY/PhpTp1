
<!doctype html>
<html lang="fr">
<head>
<meta charset="utf-8">
<link href="../css/style.css" rel="stylesheet">
        <title>DECHIFFREMENT ASYMETRIQUE</title>
</head>
<body>
<div id="pagewidth" >
            <div id="header"><h1>DECHIFFREMENT ASYMETRIQUE</h1></div>
                        <div id="maincol">
                <h2>Déchiffrement d'un texte avec une clé privée de récepteur + clé publique & nonce de l'émetteur</h2>
                <p>Le message a été lu dans le fichier ./ressources/monfichiercrypte.txt</p>
                <?php
// Lecture clé privée du récepteur
$cheminacces = getcwd()."/recepteur/macleprivee.txt";
$fichier =fopen($cheminacces,"r");
$Rcleprivee = fgets($fichier);
fclose($fichier);   

// Lecture clé publique de l'émetteur
$cheminacces = getcwd()."/emetteur/maclepublique.txt";
$fichier =fopen($cheminacces,"r");
$Eclepublique = fgets($fichier);
fclose($fichier);

//  Lecture nonce de l'émetteur
$cheminacces = getcwd()."/emetteur/monnonce.txt";
$fichier =fopen($cheminacces,"r");
$nonce = fgets($fichier);
fclose($fichier);

// Lecture message
$cheminacces = getcwd()."/ressources/monfichiercrypte.txt";
$fichier =fopen($cheminacces,"r");
$uneligne = fgets($fichier);
fclose($fichier);


$RcoupleClePrivClePubPourDechiffrement = sodium_crypto_box_keypair_from_secretkey_and_publickey($Rcleprivee, $Eclepublique);

$Enonce = sodium_hex2bin($nonce);

$messagedechiffre = sodium_crypto_box_open($uneligne, $Enonce, $RcoupleClePrivClePubPourDechiffrement);

echo "Voici le message déchiffré : " . $messagedechiffre;
?>
              
        </div>
             <div id="leftcol">
         <?php require('menu.htm');?>
            </div>
        </div>
    </body>
</html>