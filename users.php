<?php
require '../includes/init.php';
require_admin();
$errors = [];
$id = (int) champ($_GET, 'id');
$v = $id ? q('SELECT * FROM users WHERE id = ?', [$id])->fetch() : ['nom' => '', 'email' => '', 'role' => 'secretaire', 'photo' => null];
if (!$v) { redirect('users.php'); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    if (champ($_POST, 'action') === 'supprimer') {
        $del = (int) champ($_POST, 'id');
        if ($del === (int) user()['id']) { flash('Vous ne pouvez pas supprimer votre propre compte.', 'err'); }
        else {
            photo_supprimer(q('SELECT photo FROM users WHERE id = ?', [$del])->fetchColumn() ?: null);
            q('DELETE FROM users WHERE id = ?', [$del]);
            flash('Utilisateur supprimé.');
        }
        redirect('users.php');
    }
    foreach (['nom', 'email', 'role'] as $c) { $v[$c] = champ($_POST, $c); }
    $mdp = champ($_POST, 'mot_de_passe');
    if ($v['nom'] === '' || mb_strlen($v['nom']) > 100) { $errors['nom'] = 'Obligatoire.'; }
    if (!filter_var($v['email'], FILTER_VALIDATE_EMAIL)) { $errors['email'] = 'E-mail invalide.'; }
    elseif (q('SELECT 1 FROM users WHERE email = ? AND id <> ?', [$v['email'], $id])->fetchColumn()) { $errors['email'] = 'E-mail déjà utilisé.'; }
    if (!in_array($v['role'], ['admin', 'secretaire'], true)) { $errors['role'] = 'Rôle invalide.'; }
    elseif ($id === (int) user()['id'] && $v['role'] !== 'admin') { $errors['role'] = 'Vous ne pouvez pas retirer votre rôle admin.'; }
    if ((!$id || $mdp !== '') && strlen($mdp) < 6) { $errors['mot_de_passe'] = '6 caractères minimum.'; }
        $f = $_FILES['photo'] ?? null;
    $photoExt = null;
    if ($f && $f['error'] !== UPLOAD_ERR_NO_FILE) { [$photoExt, $msg] = photo_verifier($f); if ($msg) { $errors['photo'] = $msg; } }
    elseif (empty($v['photo'])) { $errors['photo'] = 'La photo est obligatoire.'; }
    if (!$errors) {
        $photo = $v['photo'] ?? null;
        if ($photoExt) { $photo = photo_enregistrer($f, $photoExt); photo_supprimer($v['photo'] ?? null); }
        $data = [$v['nom'], $v['email'], $v['role'], $photo];
        if ($id) {
            q('UPDATE users SET nom = ?, email = ?, role = ?, photo = ? WHERE id = ?', [...$data, $id]);
            if ($mdp !== '') { q('UPDATE users SET mot_de_passe = ? WHERE id = ?', [password_hash($mdp, PASSWORD_DEFAULT), $id]); }
        } else {
            q('INSERT INTO users (nom, email, role, photo, mot_de_passe) VALUES (?, ?, ?, ?, ?)', [...$data, password_hash($mdp, PASSWORD_DEFAULT)]);
        }
        flash('Utilisateur enregistré.');
        redirect('users.php');
    }
}
$rows = q('SELECT id, nom, email, role, photo FROM users ORDER BY nom')->fetchAll();
$title = 'Utilisateurs';
require '../includes/header.php';
?>
<p><a class="btn primary" href="#ajouter">Ajouter un utilisateur</a></p>
<div class="scroll"><table>
<tr><th></th><th>Nom</th><th>E-mail</th><th>Rôle</th><th>Actions</th></tr>
<?php foreach ($rows as $u): ?>
<tr><td><?= avatar_user($u) ?></td><td><?= e($u['nom']) ?></td><td><?= e($u['email']) ?></td><td><?= e($u['role']) ?></td>
<td class="actions"><a class="btn" href="?id=<?= $u['id'] ?>">Modifier</a>
<form method="post" onsubmit="return confirm('Supprimer cet utilisateur ?')"><?= csrf() ?><input type="hidden" name="id" value="<?= $u['id'] ?>"><button class="btn danger" name="action" value="supprimer">Supprimer</button></form></td></tr>
<?php endforeach; ?>
</table></div>
<h2 id="ajouter"><?= $id ? 'Modifier' : 'Ajouter' ?> un utilisateur</h2>
<form method="post" class="card form" enctype="multipart/form-data">
  <?= csrf() ?>
  <label>Nom <input name="nom" value="<?= e($v['nom']) ?>" required><?= err($errors, 'nom') ?></label>
  <label>E-mail <input type="email" name="email" value="<?= e($v['email']) ?>" required><?= err($errors, 'email') ?></label>
  <label>Rôle <select name="role"><option value="secretaire">secretaire</option><option value="admin" <?= $v['role'] === 'admin' ? 'selected' : '' ?>>admin</option></select><?= err($errors, 'role') ?></label>
  <label>Photo (JPG, PNG, WebP, 2 Mo max) <?php if (!empty($v['photo'])) { echo avatar_user($v, 'grand'); } ?>
    <input type="file" name="photo" accept="image/jpeg,image/png,image/webp" <?= empty($v['photo']) ? 'required' : '' ?>><?= err($errors, 'photo') ?></label>
  <label>Mot de passe <?= $id ? '(vide = inchangé)' : '' ?><input type="password" name="mot_de_passe" <?= $id ? '' : 'required' ?>><?= err($errors, 'mot_de_passe') ?></label>
  <button class="btn primary">Enregistrer</button>
</form>
<?php require '../includes/footer.php';
