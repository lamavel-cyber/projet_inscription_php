<?php
require '../includes/init.php';
user();
$errors = [];
$id = (int) champ($_GET, 'id');
$v = ($id ? q('SELECT * FROM departements WHERE id = ?', [$id])->fetch() : false) ?: ['nom' => '', 'code' => '', 'prefixe' => ''];
if ($id && !isset($v['id'])) { redirect('departements.php'); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    require_admin();
    if (champ($_POST, 'action') === 'supprimer') {
        $del = (int) champ($_POST, 'id');
        // Refus tant que des parcours ou des étudiants dépendent du département
        $lies = q('SELECT (SELECT COUNT(*) FROM parcours WHERE departement_id = ?) + (SELECT COUNT(*) FROM students WHERE departement_id = ?)', [$del, $del])->fetchColumn();
        if ($lies) { flash('Suppression refusée : ce département a encore des parcours ou des étudiants.', 'err'); }
        else { q('DELETE FROM departements WHERE id = ?', [$del]); flash('Département supprimé.'); }
        redirect('departements.php');
    }
    $ancien = $v['prefixe'];
    $v = array_merge($v, ['nom' => champ($_POST, 'nom'), 'code' => strtoupper(champ($_POST, 'code')), 'prefixe' => champ($_POST, 'prefixe')]);
    if ($v['nom'] === '' || mb_strlen($v['nom']) > 100) { $errors['nom'] = 'Obligatoire.'; }
    elseif (q('SELECT 1 FROM departements WHERE nom = ? AND id <> ?', [$v['nom'], $id])->fetchColumn()) { $errors['nom'] = 'Ce nom existe déjà.'; }
    if (!preg_match('/^[A-Z]{2,10}$/', $v['code'])) { $errors['code'] = '2 à 10 lettres.'; }
    if (!preg_match('/^[1-9][0-9]$/', $v['prefixe'])) { $errors['prefixe'] = 'Nombre entre 10 et 99.'; }
    elseif (q('SELECT 1 FROM departements WHERE prefixe = ? AND id <> ?', [$v['prefixe'], $id])->fetchColumn()) { $errors['prefixe'] = 'Préfixe déjà utilisé.'; }
    elseif ($id && $ancien != $v['prefixe'] && q('SELECT 1 FROM students WHERE departement_id = ?', [$id])->fetchColumn()) { $errors['prefixe'] = 'Impossible : des matricules utilisent ce préfixe.'; }
    if (!$errors) {
        $data = [$v['nom'], $v['code'], $v['prefixe']];
        if ($id) { q('UPDATE departements SET nom = ?, code = ?, prefixe = ? WHERE id = ?', [...$data, $id]); }
        else { q('INSERT INTO departements (nom, code, prefixe) VALUES (?, ?, ?)', $data); }
        flash('Département enregistré.');
        redirect('departements.php');
    }
}
$rows = q('SELECT d.*, (SELECT COUNT(*) FROM parcours p WHERE p.departement_id = d.id) AS np,
    (SELECT COUNT(*) FROM students s WHERE s.departement_id = d.id) AS ns FROM departements d ORDER BY d.nom')->fetchAll();
$title = 'Départements';
require '../includes/header.php';
?>
<p><a class="btn primary" href="parcours.php">Gérer les parcours</a></p>
<div class="scroll"><table>
<tr><th>Nom</th><th>Code</th><th>Préfixe</th><th>Parcours</th><th>Étudiants</th><th>Actions</th></tr>
<?php foreach ($rows as $d): ?>
<tr><td><?= e($d['nom']) ?></td><td><?= e($d['code']) ?></td><td><?= $d['prefixe'] ?></td>
<td><?= $d['np'] ?><?= $d['np'] < 2 ? ' ⚠ ajoutez-en (2 minimum)' : '' ?></td><td><?= $d['ns'] ?></td>
<td class="actions"><?php if (is_admin()): ?><a class="btn" href="?id=<?= $d['id'] ?>">Modifier</a>
<form method="post" onsubmit="return confirm('Supprimer ce département ?')"><?= csrf() ?><input type="hidden" name="id" value="<?= $d['id'] ?>"><button class="btn danger" name="action" value="supprimer">Supprimer</button></form><?php endif; ?></td></tr>
<?php endforeach; ?>
</table></div>
<?php if (is_admin()): ?>
<h2><?= $id ? 'Modifier' : 'Ajouter' ?> un département</h2>
<form method="post" class="card form">
  <?= csrf() ?>
  <label>Nom <input name="nom" value="<?= e($v['nom']) ?>" required><?= err($errors, 'nom') ?></label>
  <label>Code <input name="code" value="<?= e($v['code']) ?>" required><?= err($errors, 'code') ?></label>
  <label>Préfixe <input type="number" name="prefixe" min="10" max="99" value="<?= e($v['prefixe']) ?>" required><?= err($errors, 'prefixe') ?></label>
  <button class="btn primary">Enregistrer</button>
</form>
<?php endif; require '../includes/footer.php';
