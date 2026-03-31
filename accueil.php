<?php
session_start();

// Si personne n'est connecté, on dégage vers l'index
if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit();
}

$user = $_SESSION['user'];
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="bootstrap.css">
    <title>Accueil</title>
</head>

<body class="container mt-5">

    <h1>Bienvenue, <?= htmlspecialchars($user['prenom']) ?> !</h1>

    <?php if ($user['type'] == 1): ?>
        <div class="alert alert-info">
            <h3>Espace Professeur</h3>
            <p>Vous pouvez consulter les comptes rendus de vos élèves ci-dessous.</p>
            <a href="liste_rendus.php" class="btn btn-primary btn-lg">Voir les comptes rendus</a>
        </div>

    <?php else: ?>
        <div class="alert alert-success">
            <h3>Espace Étudiant</h3>
            <p>Déposez vos comptes rendus ou consultez vos corrections.</p>
            <a href="compte_rendus.php" class="btn btn-success btn-lg">Déposer un compte rendu</a>
        </div>
    <?php endif; ?>

    <br>
    <a href="deconnexion.php" class="btn btn-danger btn-sm">Déconnexion</a>

</body>

</html>