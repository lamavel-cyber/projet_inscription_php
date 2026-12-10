<?php
require 'includes/init.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $u = q('SELECT * FROM users WHERE email = ?', [champ($_POST, 'email')])->fetch();
    if ($u && password_verify(champ($_POST, 'mot_de_passe'), $u['mot_de_passe'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $u['id'];
        redirect('pages/dashboard.php');
    }
    $error = 'E-mail ou mot de passe incorrect.';
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Connexion · Inscriptions</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="auth auth-login">
<div class="auth-card">
  <section class="auth-art">
    <span class="auth-logo">INSCRIPTIONS</span>
    <h2>Bienvenue<br>dans votre espace</h2>
    <p>Gérez simplement les inscriptions et réinscriptions des étudiants.</p>
  </section>
  <section class="auth-form">
    <form method="post">
      <h1>Connexion</h1>
      <p class="auth-sub">Connectez-vous à votre compte pour continuer.</p>
      <?php if ($error): ?><p class="flash err"><?= e($error) ?></p><?php endif; ?>
      <?= csrf() ?>
      <label>E-mail
        <input type="email" name="email" placeholder="nom@exemple.com" autocomplete="username" required>
      </label>
      <label>Mot de passe
        <input type="password" name="mot_de_passe" placeholder="••••••••" autocomplete="current-password" required>
      </label>
      <button class="auth-btn">Se connecter</button>
    </form>
  </section>
</div>
</body>
</html>