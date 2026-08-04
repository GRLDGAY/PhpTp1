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
    <div id="pagewidth">
        <div id="header">
            <h1>Librairie PDO - BD</h1>
        </div>
        <div id="maincol">
            <h2>Parade aux injections SQL : LOGIN - MDP</h2>
            <form action=authentificationtraitementconnexion.php method=post>
                Login : <input type=text name=txtnom>
                <br />
                Mot de passe : <input type=password name=txtmdp>
                <p>
                    <input type=submit value=Valider />
                    <input type=reset value=Effacer />
                </p>
            </form>
            <?php
            if (isset($_SESSION["login"])) {
                echo "<h2 class=error>Il faut saisir un login & un mot de passe correct !!!</h2>";
            }
            ?>
        </div>
        <div id="leftcol">
            <a href="../index.php">Accueil</a>
            <br />
            <a href="authentificationform.php">Inj SQL (Accès back office) : Login - Mdp</a>
            <br />
            <a href="../recherchebasecompte/rechercheform.php">Inj SQL (Liste login-mdp) : Recherche</a>
            <br />
        </div>


    </div>
</body>

</html>