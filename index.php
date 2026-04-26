<?php
require_once 'pdo.php';

session_start();

$erreur = '';

function obtenir_utilisateur_db($nom_utilisateur, $mot_de_passe) {
    $pdo = connecter_db();
    
    $USER_TABLE = 'membres';
    
    $sql = "SELECT id, email AS nom_utilisateur, droits_utilisateurs AS role FROM {$USER_TABLE} WHERE email = :nom_utilisateur AND password = :mot_de_passe";
    
    $stmt = $pdo->prepare($sql);
    
    $stmt->execute([
        'nom_utilisateur' => $nom_utilisateur,
        'mot_de_passe'    => $mot_de_passe
    ]);
    
    return $stmt->fetch();
}


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nom_utilisateur = $_POST['nom_utilisateur'];
    $mot_de_passe = $_POST['mot_de_passe'];

    //echo($nom_utilisateur);
    //echo($mot_de_passe);

    if ($nom_utilisateur == null && $mot_de_passe == null) {
        $erreur = '';
    }
    else{
        $utilisateur = obtenir_utilisateur_db($nom_utilisateur, $mot_de_passe); 
        if ($utilisateur) {
            // AUTHENTIFICATION RÉUSSIE : Sauvegarde des données dans la session
            $_SESSION['nom_utilisateur'] = $utilisateur['nom_utilisateur'];
            $_SESSION['role'] = $utilisateur['role'];
            $_SESSION['id'] = $utilisateur['id'];
            
            // Redirection vers le tableau de bord
            header("Location: user.php"); 
            exit(); 
        } 
        else {
            $erreur = "Identifiants incorrects";
        }
    }
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <title>Aéroclub - Connexion</title>
    <meta charset="utf-8"> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    
    <link href="style.css" rel="stylesheet" type="text/css" /> 
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" 
          rel="stylesheet" 
          integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" 
          crossorigin="anonymous">
    <style>
        body {
            background-image: url('photos/background.jpg');
            background-size: cover;
            background-position: center center;
            background-repeat: no-repeat;
            background-attachment: fixed
        }
    </style>
</head>
<body>
    <article class="centre">
        <div class="formulaire-connexion">
            <h2 class="centre">Se connecter</h2>

            <?php 
            if (!empty($erreur)) {  
                echo '<p class="erreur-message">❌ ' . htmlspecialchars($erreur) . '</p>';
            }
            ?>

            <form method="POST" action="">
                <div>
                    <label for="nom_utilisateur">Adresse mail :</label>
                    <input type="text" id="nom_utilisateur" name="nom_utilisateur" required>
                </div>
                <div>
                    <label for="mot_de_passe">Mot de passe :</label>
                    <input type="password" id="mot_de_passe" name="mot_de_passe" required>
                </div>
                <div>
                    <button type="submit">Se connecter</button>
                </div>
            </form>
        </div>
    </article>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
<footer>
    © 2025 Aéroclub - Tous droits réservés
</footer>
</html>
