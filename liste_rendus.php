<?php
session_start();
require_once("_conf.php");

if (!isset($_SESSION['user']) || $_SESSION['user']['type'] != 1) {
    header("Location: index.php");
    exit();
}

$connexion = mysqli_connect($serveur, $user, $pwd, $bdd);

// Requête pour lier 'cr' et 'utilisateur'
$query = "SELECT cr.*, utilisateur.nom, utilisateur.prenom 
          FROM cr 
          INNER JOIN utilisateur ON cr.num_utilisateur = utilisateur.num 
          ORDER BY cr.num DESC";
$resultat = mysqli_query($connexion, $query);
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Liste des CR</title>
    <style>
        body {
            background-color: #f4f7f6;
            font-family: sans-serif;
            padding: 20px;
        }

        .container {
            max-width: 900px;
            margin: 0 auto;
        }

        .header-box {
            background: #f8f0ff;
            border: 4px solid #9238ca;
            padding: 15px;
            border-radius: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        th {
            background-color: #9238ca;
            color: white;
            padding: 12px;
            text-align: left;
        }

        td {
            padding: 12px;
            border-bottom: 1px solid #eee;
            vertical-align: top;
        }

        tr:hover {
            background-color: #fbf8ff;
        }

        .btn-comment {
            background: #9238ca;
            color: white;
            text-decoration: none;
            padding: 8px 15px;
            border-radius: 5px;
            font-weight: bold;
            display: inline-block;
        }

        .cr-text {
            color: #555;
            font-size: 0.9em;
            margin-top: 5px;
            display: block;
            max-width: 400px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header-box">
            <h2 style="margin:0; color:#9238ca;">Travaux des élèves</h2>
            <a href="accueil.php" style="color:#9238ca; text-decoration:none; font-weight:bold;">← Accueil</a>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Élève</th>
                    <th>Compte Rendu</th>
                    <th style="text-align: right;">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($resultat)): ?>
                    <tr>
                        <td>
                            <strong><?= htmlspecialchars($row['nom']) ?> <?= htmlspecialchars($row['prenom']) ?></strong><br>
                            <small style="color:#888;"><?= $row['date'] ?></small>
                        </td>

                        <td>
                            <span style="font-weight: bold; color: #333;"><?= htmlspecialchars($row['titre']) ?></span>
                            <span class="cr-text"><?= htmlspecialchars($row['description']) ?></span>
                        </td>

                        <td style="text-align: right;">
                            <a href="corriger_rendu.php?num=<?= $row['num'] ?>" class="btn-comment">Commenter</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>

</html>