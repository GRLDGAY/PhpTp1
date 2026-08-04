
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
                <h2>Chiffrement d'un texte avec clé privée de l'émetteur & clé publique du récepteur</h2>
                <?php
// https://roukmoute.github.io/php/2017/12/07/php_7_2_libsodium/
// https://jolicode.com/blog/libsodium-pour-les-nuls-ou-la-cryptographie-en-php

// Dans l'énoncé, sépare les 2 codes : EMETTEUR & RECEPTEUR
// Et indique les données à échanger : clé pub de R vers E, nonce & clé pub & message de E vers R

/*
    Emetteur : création paire de clés asymétriques (publique et privée)
    Récepteur : création paire de clés asymétriques (publique et privée)
    Echangent des clés publiques
    Emetteur : chiffrement message avec sa clé privée & clé publique du récepteur
    Récepteur : déchiffrement message avec sa clé privée & clé publique de l'émetteur

Av 
    Message déchiffrable uniquement par récepteur
    Message non déchiffrable par émetteur
    Poss de signer des données envoyés : 2nde caract du chiff asym
*/
// Emetteur : Génération aléatoire couple clé privée - clé publique associée
$EmoncoupleClePrivClePub = sodium_crypto_box_keypair();
// Emetteur : Extraction de la clé privée à garder
$Ecleprivee = sodium_crypto_box_secretkey($EmoncoupleClePrivClePub);
// Emetteur : Extraction de la clé publique à transmettre au récepteur
$Eclepublique = sodium_crypto_box_publickey($EmoncoupleClePrivClePub);

$Enonce = random_bytes(SODIUM_CRYPTO_SECRETBOX_NONCEBYTES);

// Stockage des données de l'émetteur : clé priv + clé publique + nonce
// Stockage du nonce converti en hexa. 
                $cheminacces = getcwd()."/emetteur/monnonce.txt";
                $fichier =fopen($cheminacces,"w");
                $nonce = sodium_bin2hex($Enonce);
                fwrite($fichier,$nonce);
// Stockage de la clé privee pour le chiffrement du message 
                $cheminacces = getcwd()."/emetteur/macleprivee.txt";
                $fichier =fopen($cheminacces,"w");
                fwrite($fichier,$Ecleprivee);
                fclose($fichier);  

// Stockage de la clé publique pour le déchiffrement du message 
                $cheminacces = getcwd()."/emetteur/maclepublique.txt";
                $fichier =fopen($cheminacces,"w");
                fwrite($fichier,$Eclepublique);
                fclose($fichier); 

// Récepteur
$RmoncoupleClePrivClePub = sodium_crypto_box_keypair();
// Récepteur : Extraction de la clé privée à garder
$Rcleprivee = sodium_crypto_box_secretkey($RmoncoupleClePrivClePub);
// Récepteur : Extraction de la clé publique à transmettre au récepteur
$Rclepublique = sodium_crypto_box_publickey($RmoncoupleClePrivClePub);

// Stockage des données du récepteur : clé priv + clé publique
// Stockage de la clé privee pour le déchiffrement du message 
                $cheminacces = getcwd()."/recepteur/macleprivee.txt";
                $fichier =fopen($cheminacces,"w");
                fwrite($fichier,$Rcleprivee);
                fclose($fichier);  

// Stockage de la clé publique pour le déchiffrement du message 
                $cheminacces = getcwd()."/recepteur/maclepublique.txt";
                $fichier =fopen($cheminacces,"w");
                fwrite($fichier,$Rclepublique);
                fclose($fichier); 

// Emetteur : Création d'un couple clé privée (émetteur) - clé publique (récepteur) qui sera utilisé pour le chiffrement du message
$EcoupleClePrivClePubPourChiffrement = sodium_crypto_box_keypair_from_secretkey_and_publickey($Ecleprivee, $Rclepublique);

// Chiffrement du message
$messagechiffre = sodium_crypto_box($_REQUEST["monmessage"], $Enonce, $EcoupleClePrivClePubPourChiffrement);

// Stockage du message chiffré
                $cheminacces = getcwd()."/ressources/monfichiercrypte.txt";
                $fichier =fopen($cheminacces,"w");
                fwrite($fichier,$messagechiffre);
                fclose($fichier);  

               ?>
        </div>
             <div id="leftcol">
         <?php require('menu.htm');?>
            </div>
        </div>
    </body>
</html>