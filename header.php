<?php $me = user(); $page = basename($_SERVER['SCRIPT_NAME'], '.php'); $section = champ($_GET, 'section'); ?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title) ?> · Inscriptions</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<aside>
  <strong>🎓 Inscriptions</strong>
  <nav>
  <?php
  $menu = ['dashboard' => 'Tableau de bord', 'students' => 'Étudiants'];
  foreach ($menu as $file => $label): ?>
    <a href="<?= $file ?>.php" class="<?= $page === $file && !($file === 'dashboard' && $section === 'inscriptions') ? 'active' : '' ?>"><?= $label ?></a>
  <?php endforeach; ?>
  <a href="dashboard.php?section=inscriptions#inscriptions" class="<?= $page === 'dashboard' && $section === 'inscriptions' ? 'active' : '' ?>">Inscriptions</a>
  <a href="departements.php" class="<?= in_array($page, ['departements', 'parcours'], true) ? 'active' : '' ?>">Départements</a>
  <?php if (is_admin()): ?>
    <a href="users.php" class="<?= $page === 'users' ? 'active' : '' ?>">Utilisateurs</a>
  <?php endif; ?>
  </nav>
</aside>
<main>
  <div class="topbar">
  <details class="profil">
    <summary><?php if ($me['photo']): ?><img class="avatar" src="../uploads/<?= e($me['photo']) ?>" alt=""><?php else: ?><span class="avatar"><?= e(mb_strtoupper(mb_substr($me['nom'], 0, 1))) ?></span><?php endif; ?></summary>
    <div class="menu">
      <p><b><?= e($me['nom']) ?></b><br><small><?= e($me['role']) ?></small></p>
      <?php if (is_admin()): ?><a class="btn" href="users.php?id=<?= $me['id'] ?>">Mon compte</a><?php endif; ?>
      <form method="post" action="../logout.php"><?= csrf() ?><button class="btn danger">Déconnexion</button></form>
    </div>
  </details>
</div>
<h1><?= e($title) ?></h1>
<?php if (isset($_SESSION['flash'])): [$type, $msg] = $_SESSION['flash']; unset($_SESSION['flash']); ?>
  <p class="flash <?= e($type) ?>"><?= e($msg) ?></p>
<?php endif; ?>
