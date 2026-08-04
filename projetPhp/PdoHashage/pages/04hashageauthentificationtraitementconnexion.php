<?php
session_start();
$login = filter_input(INPUT_POST, 'txtnom', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
$mdp = filter_input(INPUT_POST, 'txtmdp', FILTER_SANITIZE_FULL_SPECIAL_CHARS);

//$login = $_REQUEST['txtnom'];
//$mdp = $_REQUEST['txtmdp'];

//connexion au serveur MySQL & à la base de données
$connexion = new PDO("mysql:host=mysql;dbname=b3sio2pdohashage", "root", "root");
// Activiation des messages d'erreurs
// Par défaut PDO n'affiche pas les  erreurs des requêtes. Activation obligatoire
$connexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);



$requete = "select login, mdp from user where login = :paramLogin";
$mesdonnees = $connexion->prepare($requete);
$mesdonnees->bindParam('paramLogin', $login, PDO::PARAM_STR);

try {
  $mesdonnees->execute();
} catch (PDOException $e) {
  die('<span class=error>Erreur : </span>' . $e->getMessage());
}

// lecture de la 1ère ligne
$uneligne = $mesdonnees->fetch();

if (password_verify($mdp, $uneligne['mdp'])) {
  $_SESSION["login"] = $login;
  header("Location:05hashageauthentificationbackoffice.php");
} else {
  $_SESSION["erreur"] = "Erreur";
  header("Location:03hashageauthentificationform.php");
}
?>