<?php
session_start();
// Injection SQL

// login : 'or 1=1 #  pour connexion à un back office
// Parade aux injections SQL avec requêtes préparées
// https://www.php.net/manual/fr/pdo.prepared-statements.php
// http://thomasrossier.fr/papers/PHP-PDO-Requetes-preparees.php

// PDO : https://www.php.net/manual/fr/book.pdo.php


// Récupération des données saisies dans le form
$login = $_REQUEST['txtnom'];
$mdp = $_REQUEST['txtmdp'];

//connexion au serveur MySQL & à la base de données
$connexion = new PDO("mysql:host=mysql;dbname=b3sio2pdoinjections", "root", "root");
// Activiation des messages d'erreurs
// Par défaut PDO n'affiche pas les  erreurs des requêtes. Activation obligatoire
$connexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// préparation de la requête à exécuter
/*  $requete = "select login, mdp from user where login = '" . $login . "' and mdp = '" . $mdp . "'";

    try
    {
	$mesdonnees = $connexion->query($requete);
    } catch(PDOException $e)
    {
    	die('<span class=error>Erreur : </span>' . $e->getMessage());
    }

*/

// Req préparée => injection en echec
$requete = "select login, mdp from user where login = :paramLogin and mdp = :paramMdp";
$mesdonnees = $connexion->prepare($requete);
$mesdonnees->bindParam('paramLogin', $login, PDO::PARAM_STR);
$mesdonnees->bindParam('paramMdp', $mdp, PDO::PARAM_STR);

try {
  $mesdonnees->execute();
} catch (PDOException $e) {
  die('<span class=error>Erreur : </span>' . $e->getMessage());
}

// lecture de la 1ère ligne
$uneligne = $mesdonnees->fetch();


// Vérification login & mdp
if ($uneligne == true) {
  $_SESSION["login"] = $login;
  header("Location:authentificationbackoffice.php");  // Redirection automatique vers la page backoffice.php, si l'identification est correcte
} else {
  $_SESSION["login"] = "erreur";
  header("Location:authentificationform.php"); // Redirection automatique vers la page form.php, si l'identification est incorrecte
}
