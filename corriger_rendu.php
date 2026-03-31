<?php
session_start();
require_once("_conf.php");

if (!isset($_SESSION['user']) || $_SESSION['user']['type'] != 1) {
    header("Location: index.php");
    exit();
}

$connexion = mysqli_connect($serveur, $user, $pwd, $bdd);

if (isset($_GET['num'])) {
    $num_cr = mysqli_real_escape_string($connexion, $_GET['num']);
} else {
    header("Location: liste_rendus.php");
    exit();
}

// TRAITEMENT : Enregistrement du commentaire
if (isset($_POST['send_comment'])) {
    $commentaire = mysqli_real_escape_string($connexion, $_POST['commentaire']);

    // Cette requête fonctionnera uniquement si tu as exécuté le code SQL ci-dessus
    $query_update = "UPDATE cr SET commentaire_prof = '$commentaire' WHERE num = '$num_cr'";

    if (mysqli_query($connexion, $query_update)) {
        header("Location: liste_rendus.php");
        exit();
    } else {
        die("Erreur SQL : " . mysqli_error($connexion));
    }
}

// LECTURE : On récupère les infos
$query_select = "SELECT cr.*, utilisateur.nom, utilisateur.prenom 
                 FROM cr 
                 JOIN utilisateur ON cr.num_utilisateur = utilisateur.num 
                 WHERE cr.num = '$num_cr'";
$res = mysqli_query($connexion, $query_select);
$data = mysqli_fetch_assoc($res);
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Corriger le rendu</title>
    <style>
        body {
            background-color: #f4f7f6;
            font-family: sans-serif;
            padding: 40px;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
        }

        fieldset {
            background: #f8f0ff;
            border: 6px solid #9238ca;
            border-radius: 10px;
            padding: 25px;
        }

        legend {
            font-weight: bold;
            color: #9238ca;
            font-size: 1.3em;
            padding: 0 10px;
        }

        .box {
            background: white;
            padding: 15px;
            border-radius: 5px;
            border: 1px solid #ccc;
            margin-bottom: 20px;
            min-height: 50px;
        }

        textarea {
            width: 100%;
            padding: 10px;
            border: 2px solid #9238ca;
            border-radius: 5px;
            box-sizing: border-box;
        }

        button {
            background: #9238ca;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            margin-top: 10px;
        }
    </style>
</head>

<body>

    <div class="container">
        <form method="post">
            <fieldset>
                <legend>Correction du compte rendu</legend>

                <p><strong>Élève :</strong> <?= htmlspecialchars($data['nom']) ?> <?= htmlspecialchars($data['prenom']) ?></p>

                <label><strong>Contenu de l'élève :</strong></label>
                <div class="box">
                    <?= nl2br(htmlspecialchars($data['description'] ?? '')) ?>
                </div>

                <label><strong>Votre Commentaire :</strong></label>
                <textarea name="commentaire" rows="6"><?= htmlspecialchars($data['commentaire_prof'] ?? '') ?></textarea>

                <button type="submit" name="send_comment">Enregistrer le commentaire</button>
                <a href="liste_rendus.php" style="margin-left:15px; color:#9238ca; text-decoration:none;">Annuler</a>
            </fieldset>
        </form>
    </div>

</body>

</html>