<?php
session_start();
require_once("_conf.php");
$erreur = "";

if (isset($_POST['send_con'])) {
  $connexion = mysqli_connect($serveur, $user, $pwd, $bdd);
  if (!$connexion) {
    die("Erreur de connexion");
  }

  $login = mysqli_real_escape_string($connexion, $_POST['login']);
  $mdp_saisi = $_POST['password']; // Mot de passe en clair tapé par l'utilisateur

  $query = "SELECT * FROM utilisateur WHERE login = '$login'";
  $resultat = mysqli_query($connexion, $query);

  if ($user_data = mysqli_fetch_assoc($resultat)) {
    // --- VÉRIFICATION DU HACHAGE ---
    if (password_verify($mdp_saisi, $user_data['password'])) {
      $_SESSION['user'] = [
        'num'    => $user_data['num'],
        'nom'    => $user_data['nom'],
        'prenom' => $user_data['prenom'],
        'type'   => $user_data['type']
      ];
      header("Location: accueil.php");
      exit();
    } else {
      $erreur = "Mot de passe incorrect.";
    }
  } else {
    $erreur = "Identifiant inconnu.";
  }
  mysqli_close($connexion);
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <title>Connexion</title>
  <link rel="stylesheet" href="bootstrap.css">
  <style>
    body {
      background-color: #f4f7f6;
      display: flex;
      align-items: center;
      justify-content: center;
      height: 100vh;
      margin: 0;
    }

    .login-card {
      background: white;
      padding: 2rem;
      border-radius: 10px;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
      border-top: 6px solid #9238ca;
      width: 100%;
      max-width: 400px;
    }

    .btn-custom {
      background-color: #9238ca;
      border: none;
      color: white;
    }
  </style>
</head>

<body>
  <div class="login-card">
    <h2 class="text-center mb-4">Connexion</h2>
    <?php if ($erreur): ?> <div class="alert alert-danger p-2 text-center"><?= $erreur ?></div> <?php endif; ?>
    <form method="post">
      <div class="mb-3">
        <label class="form-label">Identifiant</label>
        <input type="text" name="login" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Mot de passe</label>
        <input type="password" name="password" class="form-control" required>
      </div>
      <button name="send_con" type="submit" class="btn btn-custom w-100">Se connecter</button>
    </form>
    <div class="text-center mt-3">
      <a href="inscription.php" style="color: #9238ca;">Pas encore de compte ? S'inscrire</a>
    </div>
  </div>
</body>

</html>