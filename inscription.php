<?php
require_once("_conf.php");
$connexion = mysqli_connect($serveur, $user, $pwd, $bdd);

$message = "";

if (isset($_POST['inscription'])) {
    $nom = mysqli_real_escape_string($connexion, $_POST['nom']);
    $prenom = mysqli_real_escape_string($connexion, $_POST['prenom']);
    $login = mysqli_real_escape_string($connexion, $_POST['login']);

    // --- SÉCURITÉ : HACHAGE DU MOT DE PASSE ---
    $mdp_hache = password_hash($_POST['mdp'], PASSWORD_DEFAULT);

    $type = mysqli_real_escape_string($connexion, $_POST['type']);
    $rue = mysqli_real_escape_string($connexion, $_POST['rue']);
    $cp = mysqli_real_escape_string($connexion, $_POST['cp']);
    $ville = mysqli_real_escape_string($connexion, $_POST['ville']);
    $tel = mysqli_real_escape_string($connexion, $_POST['tel']);

    $verif = mysqli_query($connexion, "SELECT * FROM utilisateur WHERE login = '$login'");
    if (mysqli_num_rows($verif) > 0) {
        $message = "<p style='color:red;'>Ce login est déjà utilisé.</p>";
    } else {
        // On insère le $mdp_hache dans la colonne 'password'
        $query = "INSERT INTO utilisateur (nom, prenom, login, password, type, Rue, CP, Ville, tel) 
                  VALUES ('$nom', '$prenom', '$login', '$mdp_hache', '$type', '$rue', '$cp', '$ville', '$tel')";

        if (mysqli_query($connexion, $query)) {
            header("Location: index.php?success=1");
            exit();
        } else {
            $message = "<p style='color:red;'>Erreur SQL : " . mysqli_error($connexion) . "</p>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Inscription</title>
    <style>
        body {
            background-color: #f4f7f6;
            font-family: sans-serif;
            display: flex;
            justify-content: center;
            padding: 20px;
        }

        fieldset {
            background: #f8f0ff;
            border: 6px solid #9238ca;
            border-radius: 10px;
            padding: 20px;
            width: 400px;
        }

        legend {
            font-weight: bold;
            color: #9238ca;
            font-size: 1.3em;
            padding: 0 10px;
        }

        input,
        select {
            width: 100%;
            padding: 10px;
            margin-bottom: 12px;
            border: 2px solid #9238ca;
            border-radius: 5px;
            box-sizing: border-box;
        }

        button {
            width: 100%;
            background: #9238ca;
            color: white;
            border: none;
            padding: 12px;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
        }
    </style>
</head>

<body>
    <form method="post">
        <fieldset>
            <legend>Créer un compte</legend>
            <?= $message ?>
            <input type="text" name="nom" placeholder="Nom" required>
            <input type="text" name="prenom" placeholder="Prénom" required>
            <input type="text" name="login" placeholder="Login" required>
            <input type="password" name="mdp" placeholder="Mot de passe" required>
            <select name="type">
                <option value="0">Étudiant</option>
                <option value="1">Professeur</option>
            </select>
            <input type="text" name="rue" placeholder="Rue" required>
            <input type="text" name="cp" placeholder="Code Postal" required>
            <input type="text" name="ville" placeholder="Ville" required>
            <input type="text" name="tel" placeholder="Téléphone" required>
            <button type="submit" name="inscription">S'inscrire</button>
        </fieldset>
    </form>
</body>

</html>