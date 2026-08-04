<?php
session_start();
?>

<?php
echo "<link href='../css/style.css' rel='stylesheet'>";

$login=filter_input(INPUT_POST,'txtnom', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
$mdp=filter_input(INPUT_POST,'txtmdp', FILTER_SANITIZE_FULL_SPECIAL_CHARS);

//$login = $_REQUEST['txtnom'];
//$mdp = $_REQUEST['txtmdp'];

// Hashage du mdp
// Il est  recommandé de ne pas générer son propre salt. password_hash génère un salt sécurisé automatiquement.
$options = [
    'cost' => 12,
];
$mdp = password_hash($mdp, PASSWORD_DEFAULT, $options);

 //connexion au serveur MySQL & à la base de données
$connexion = new PDO("mysql:host=mysql;dbname=b3sio2pdohashage", "root", "root");
// Activiation des messages d'erreurs
// Par défaut PDO n'affiche pas les  erreurs des requêtes. Activation obligatoire
$connexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

 
  // Req préparée => injection en echec
      $requete = "insert into user(login, mdp) values (:paramLogin, :paramMdp)";
    $mesdonnees=$connexion->prepare($requete);
    $mesdonnees->bindParam('paramLogin',$login, PDO::PARAM_STR);
       $mesdonnees->bindParam('paramMdp',$mdp, PDO::PARAM_STR);

     try
    {
    $mesdonnees->execute();
    } catch(PDOException $e)
    {
      die('<span class=error>Erreur : </span>' . $e->getMessage());
    }

$_SESSION["infocreationuser"]="Le user a été créé";
header("Location:03hashageauthentificationform.php"); 
?>