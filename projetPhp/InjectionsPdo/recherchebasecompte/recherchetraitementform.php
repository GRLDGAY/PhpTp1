<!doctype html>
<html lang="fr">

<head>
  <meta charset="utf-8">
  <link href="../css/style.css" rel="stylesheet">
  <title>Librairie PDO - BD</title>
</head>

<body>
  <div id="pagewidth">
    <div id="header">
      <h1>Librairie PDO - BD</h1>
    </div>
    <div id="maincol">
      <h2>Parade aux injections SQL : RECHERCHE de produits</h2>
      <?php
      // Injection SQL

      // recherche : ' union all select login as libelle, mdp as prix  from user,produit #  pour consulter la base de comptes
      // Parade aux injections SQL avec requêtes préparées
      // https://www.php.net/manual/fr/pdo.prepared-statements.php
      // http://thomasrossier.fr/papers/PHP-PDO-Requetes-preparees.php

      // PDO : https://www.php.net/manual/fr/book.pdo.php


      // Récupération des données saisies dans le form
      $produit = $_REQUEST['txtproduit'];

      //connexion au serveur MySQL & à la base de données
      $connexion = new PDO("mysql:host=mysql;dbname=b3sio2pdoinjections", "root", "root");
      // Activiation des messages d'erreurs
      // Par défaut PDO n'affiche pas les  erreurs des requêtes. Activation obligatoire
      $connexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

      // Requête à exécuter
      /* $requete = "select libelle, prix from produit where libelle like '%$produit%'";

    try
    {
	$mesdonnees = $connexion->query($requete);
    } catch(PDOException $e)
    {
    	die('<span class=error>Erreur : </span>' . $e->getMessage());
    }

*/

      // Req préparée => injection en echec
      $requete =  "select libelle, prix from produit where libelle like :paramProduit";
      $mesdonnees = $connexion->prepare($requete);
      $produit = '%' . $produit . '%';
      $mesdonnees->bindParam('paramProduit', $produit, PDO::PARAM_STR);

      try {
        $mesdonnees->execute();
      } catch (PDOException $e) {
        die('<span class=error>Erreur : </span>' . $e->getMessage());
      }



      // lecture de la 1ère ligne
      $uneligne = $mesdonnees->fetch();


      // TtQ des lectures sont possibles
      while ($uneligne == true) {
        echo $uneligne['libelle'] . " => " . $uneligne['prix'] . " €<br />";

        //  lecture de la ligne suivante : 1 à la fois
        $uneligne = $mesdonnees->fetch();
      }
      ?>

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