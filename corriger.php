<?php
session_start();
require_once('_conf.php');

// Sécurité : Seul le prof (type 1) accède ici
if ($_SESSION['user']['type'] != 1) {
    header('Location: compte_rendus.php'); // Redirige l'élève s'il tente de venir ici
    exit();
}

$id_rendu = $_GET['id'];

// Si le prof valide le commentaire
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $com = htmlspecialchars($_POST['commentaire']);
    $update = $db->prepare("UPDATE comptes_rendus SET commentaire_prof = ? WHERE id = ?");
    $update->execute([$com, $id_rendu]);
    $msg = "Commentaire enregistré !";
}

// Récupérer les infos du compte rendu
$req = $db->prepare("SELECT * FROM comptes_rendus WHERE id = ?");
$req->execute([$id_rendu]);
$travail = $req->fetch();
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Correction - <?= htmlspecialchars($travail['titre']) ?></title>
    <link rel="stylesheet" href="bootstrap.css">
</head>

<body class="bg-light">
    <div class="container py-5">
        <a href="liste_rendus.php" class="btn btn-outline-secondary mb-4">← Retour à la liste</a>

        <div class="card shadow">
            <div class="card-header bg-dark text-white">
                <h4 class="mb-0">Travail de : <?= htmlspecialchars($travail['nom_etudiant']) ?></h4>
            </div>
            <div class="card-body">
                <h5>Sujet : <?= htmlspecialchars($travail['titre']) ?></h5>
                <hr>
                <p class="bg-light p-3 border rounded"><?= nl2br(htmlspecialchars($travail['contenu'])) ?></p>

                <form method="POST" class="mt-4">
                    <label class="fw-bold">Votre commentaire / Note :</label>
                    <textarea name="commentaire" class="form-control mb-3" rows="5"><?= htmlspecialchars($travail['commentaire_prof']) ?></textarea>
                    <button type="submit" class="btn btn-success">Enregistrer la correction</button>
                    <?php if (isset($msg)) echo "<span class='ms-3 text-success'>$msg</span>"; ?>
                </form>
            </div>
        </div>
    </div>
</body>

</html>