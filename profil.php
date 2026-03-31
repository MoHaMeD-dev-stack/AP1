<?php

require_once("_conf.php");
include("_conf.php");

function motDePasse($longueur)
{
    $Chaine = "abcdefghijklmnopqrstuvwxyz0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ!+()-/";
    $Chaine = str_shuffle($Chaine);
    $Chaine = substr($Chaine, 0, $longueur);
    return $Chaine;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $email = $_POST['email'];
    $tel = $_POST['tel'];
    $login = $_POST['login'];
    $motDePasse = $_POST['motDePasse'];
    $statut = $_POST['statut'];
    $dateNaissance = $_POST['dateNaissance'];
    $Rue = $_POST['Rue'];
    $Ville = $_POST['Ville'];
    $CP = $_POST['CP'];
    if (isset($nom) && isset($prenom) && isset($email) && isset($tel) && isset($login) && isset($motDePasse) && isset($dateNaissance) && isset($Rue) && isset($Ville) && isset($CP)) {

        $connexion = mysqli_connect($serveur, $user, $pwd, $bdd);

        if (!$connexion) {
            echo 'Erreur de connexion à la BDD';
            exit;
        }

        $motDePasseHash = password_hash($motDePasse, PASSWORD_DEFAULT);

        $requete = "INSERT INTO utilisateur
                                            (
                                                nom,
                                                prenom,
                                                tel,
                                                login,
                                                motdepasse,
                                                type,
                                                email,
                                                dateNaissance,
                                                class_id,
                                                Rue,
                                                Ville,
                                                CP
                                            ) VALUES (
                                                '$nom',
                                               '$prenom',
                                                '$tel',
                                                '$login',
                                                '$motDePasseHash',
                                                '$statut',
                                                '$email', 
                                                '$dateNaissance',
                                            
                                                 null
                                                ,'$Rue',
                                                '$Ville',
                                                '$CP'
                                                )";
        $resultat = mysqli_query($connexion, $requete);

        if (!$resultat) {
            echo 'Erreur : la requête a échoué !';
            exit;
        }

        mysqli_close($connexion);

        header('Location: index.php');
    } else {
        echo 'Veuillez remplir tous les champs.';
    }
}

?>

<form action="profil.php" method="post">
    <fieldset style="background: #f8f0ff; border: 6px solid #9238ca;">
        <legend>Profil</legend>
        <input type="text" name="nom" placeholder="Nom de famille" required><br /><br />
        <input type="text" name="prenom" placeholder="Prénom" required><br /><br />
        <input type="email" name="email" placeholder="Email" required><br /><br />
        <input type="text" name="tel" placeholder="Téléphone" required><br /><br />
        <input type="text" name="login" placeholder="login" required><br /><br />
        <input type="text" name="Rue" placeholder="Rue" required><br /><br />
        <input type="text" name="Ville" placeholder="Ville" required><br /><br />
        <input type="text" name="CP" placeholder="Code Postal" required><br /><br />
        <input type="password" name="motDePasse" placeholder="mot de passe" required><br /><br />
        <input type="date" name="dateNaissance" placeholder="dateNaissance" required><br /><br />
        <label><input type="radio" name="statut" value="0" checked>Etudiant</label>
        <label><input type="radio" name="statut" value="1">Professeur</label>


        <br><br><br>

        <button name="send_con" type="submit">Enregistrer</button>
    </fieldset>
</form>