<?php
session_start(); // Démarre le système de session pour suivre l'utilisateur connecté
require_once("_conf.php"); // Inclut le fichier contenant les paramètres de connexion à la BDD

// 1. Sécurité : Vérifier que l'utilisateur est un étudiant
if (!isset($_SESSION['user']) || $_SESSION['user']['type'] != 0) {
    header("Location: index.php"); // Redirige vers la connexion si l'utilisateur n'est pas étudiant
    exit();
}

// Établit la connexion avec la base de données
$connexion = mysqli_connect($serveur, $user, $pwd, $bdd);
$id_eleve = $_SESSION['user']['num']; // Récupère l'identifiant unique de l'élève en session

// --- LOGIQUE DE SUPPRESSION ---
if (isset($_GET['delete'])) {
    // Nettoie la variable reçue dans l'URL pour éviter les injections SQL
    $num_del = mysqli_real_escape_string($connexion, $_GET['delete']);
    // On vérifie toujours que le CR appartient bien à l'élève connecté avant de supprimer (Sécurité)
    $query_del = "DELETE FROM cr WHERE num = '$num_del' AND num_utilisateur = '$id_eleve'";
    if (mysqli_query($connexion, $query_del)) {
        // Redirige vers la page pour valider l'action et afficher le message de succès
        header("Location: compte_rendus.php?success=Compte rendu supprimé.");
        exit();
    }
}

// --- LOGIQUE POUR REMPLIR LE FORMULAIRE EN MODE ÉDITION ---
$mode_edition = false; // Variable pour savoir si on affiche le formulaire de modification ou d'ajout
$edit_titre = "";
$edit_desc = "";
$edit_num = "";

if (isset($_GET['edit'])) {
    // Nettoie l'ID reçu pour la sécurité
    $num_a_modifier = mysqli_real_escape_string($connexion, $_GET['edit']);
    // Récupère les données du CR spécifié s'il appartient à l'élève
    $res_edit = mysqli_query($connexion, "SELECT * FROM cr WHERE num = '$num_a_modifier' AND num_utilisateur = '$id_eleve'");
    if ($data_edit = mysqli_fetch_assoc($res_edit)) {
        $mode_edition = true; // On active le mode édition pour changer l'apparence du formulaire
        $edit_titre = $data_edit['titre'];
        $edit_desc = $data_edit['description'];
        $edit_num = $data_edit['num'];
    }
}

// --- TRAITEMENT DU FORMULAIRE (ENVOI OU MISE À JOUR) ---
if (isset($_POST['send_cr'])) {
    // Protège les données saisies par l'utilisateur contre les scripts malveillants
    $titre = mysqli_real_escape_string($connexion, $_POST['titre']);
    $desc = mysqli_real_escape_string($connexion, $_POST['description']);

    if (isset($_POST['num_edit']) && !empty($_POST['num_edit'])) {
        // MISE À JOUR : On modifie un compte rendu existant
        $num_upd = mysqli_real_escape_string($connexion, $_POST['num_edit']);
        $query = "UPDATE cr SET titre = '$titre', description = '$desc' WHERE num = '$num_upd' AND num_utilisateur = '$id_eleve'";
        $info = "Compte rendu mis à jour !";
    } else {
        // NOUVEL ENVOI : On crée une nouvelle ligne dans la table
        // NOW() est une fonction SQL qui insère la date et l'heure actuelles
        $query = "INSERT INTO cr (date, titre, description, num_utilisateur) VALUES (NOW(), '$titre', '$desc', '$id_eleve')";
        $info = "Nouveau compte rendu envoyé !";
    }

    if (mysqli_query($connexion, $query)) {
        // Envoie le message de confirmation via l'URL (GET)
        header("Location: compte_rendus.php?success=" . urlencode($info));
        exit();
    }
}

// Récupération de l'historique : trié par numéro décroissant (le plus récent en premier)
$query_list = "SELECT * FROM cr WHERE num_utilisateur = '$id_eleve' ORDER BY num DESC";
$resultats = mysqli_query($connexion, $query_list);
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Mes Comptes Rendus</title>
    <style>
        /* Section CSS pour le design de la page (Couleurs, espacements, bordures) */
        body {
            background-color: #f4f7f6;
            font-family: sans-serif;
            padding: 20px;
        }

        .container {
            max-width: 850px;
            margin: 0 auto;
        }

        fieldset {
            background: #f8f0ff;
            border: 6px solid #9238ca;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 30px;
        }

        legend {
            font-weight: bold;
            color: #9238ca;
            font-size: 1.2em;
            padding: 0 10px;
            background: white;
            border: 2px solid #9238ca;
            border-radius: 5px;
        }

        input[type="text"],
        textarea {
            width: 100%;
            padding: 12px;
            border: 2px solid #9238ca;
            border-radius: 5px;
            box-sizing: border-box;
            margin-bottom: 15px;
            font-size: 1em;
        }

        button {
            background: #9238ca;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
        }

        button:hover {
            background: #7a2fa9;
        }

        .cr-card {
            background: white;
            border-left: 6px solid #9238ca;
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 8px;
            position: relative;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .cr-actions {
            position: absolute;
            top: 15px;
            right: 15px;
        }

        .btn-edit {
            color: #9238ca;
            text-decoration: none;
            font-weight: bold;
            border: 1px solid #9238ca;
            padding: 4px 10px;
            border-radius: 4px;
            font-size: 0.8em;
            margin-right: 5px;
        }

        .btn-delete {
            color: #e74c3c;
            text-decoration: none;
            font-weight: bold;
            border: 1px solid #e74c3c;
            padding: 4px 10px;
            border-radius: 4px;
            font-size: 0.8em;
        }

        .btn-edit:hover {
            background: #9238ca;
            color: white;
        }

        .btn-delete:hover {
            background: #e74c3c;
            color: white;
        }

        .cancel-edit {
            color: #666;
            text-decoration: none;
            font-size: 0.9em;
            margin-left: 15px;
        }

        .success-msg {
            background: #d4edda;
            color: #155724;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 20px;
            font-weight: bold;
            border: 1px solid #c3e6cb;
        }
    </style>
</head>

<body>

    <div class="container">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom: 20px;">
            <h1 style="color:#9238ca; margin:0;">Espace Étudiant</h1>
            <a href="accueil.php" style="color:#9238ca; text-decoration:none; font-weight:bold;">← Retour Accueil</a>
        </div>

        <?php if (isset($_GET['success'])): ?>
            <div class="success-msg"><?= htmlspecialchars($_GET['success']) ?></div>
        <?php endif; ?>

        <form method="post">
            <fieldset>
                <legend><?= $mode_edition ? " Modifier le CR n°" . $edit_num : " Nouveau Compte Rendu" ?></legend>

                <input type="hidden" name="num_edit" value="<?= $edit_num ?>">

                <input type="text" name="titre" placeholder="Titre du TP / Intervention" value="<?= htmlspecialchars($edit_titre) ?>" required>
                <textarea name="description" rows="6" placeholder="Décrivez les tâches effectuées..." required><?= htmlspecialchars($edit_desc) ?></textarea>

                <button name="send_cr" type="submit"><?= $mode_edition ? "Sauvegarder les modifications" : "Envoyer le compte rendu" ?></button>

                <?php if ($mode_edition): ?>
                    <a href="compte_rendus.php" class="cancel-edit">Annuler la modification</a>
                <?php endif; ?>
            </fieldset>
        </form>

        <h2 style="color:#9238ca; border-bottom: 2px solid #9238ca; padding-bottom: 10px;">Mon Historique</h2>

        <?php if (mysqli_num_rows($resultats) > 0): ?>
            <?php while ($row = mysqli_fetch_assoc($resultats)): ?>
                <div class="cr-card">
                    <div class="cr-actions">
                        <a href="compte_rendus.php?edit=<?= $row['num'] ?>" class="btn-edit">Modifier</a>
                        <a href="compte_rendus.php?delete=<?= $row['num'] ?>"
                            class="btn-delete"
                            onclick="return confirm('Voulez-vous vraiment supprimer ce CR ?');">Supprimer</a>
                    </div>

                    <small style="color:#666;">Posté le <strong><?= $row['date'] ?></strong></small>
                    <h3 style="margin: 10px 0; color:#333;"><?= htmlspecialchars($row['titre']) ?></h3>
                    <p style="color:#555;"><?= nl2br(htmlspecialchars($row['description'])) ?></p>

                    <?php if (!empty($row['commentaire_prof'])): ?>
                        <div style="margin-top:15px; padding:10px; background:#eef9f1; border-radius:5px; border:1px dashed #2ecc71; color:#27ae60;">
                            <strong>Commentaire du prof :</strong> <?= htmlspecialchars($row['commentaire_prof']) ?>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p style="text-align:center; color:#666; margin-top:30px;">Aucun compte rendu trouvé. Utilisez le formulaire ci-dessus pour en créer un.</p>
        <?php endif; ?>
    </div>

</body>

</html>