<?php
require '../includes/init.php';
user();
$errors = [];
$id = (int) champ($_GET, 'id');
$v = $id ? q('SELECT * FROM parcours WHERE id = ?', [$id])->fetch() : ['nom' => '', 'departement_id' => ''];
if (!$v) { redirect('parcours.php'); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    require_admin();
    if (champ($_POST, 'action') === 'supprimer') {
        $del = (int) champ($_POST, 'id');
        if (q('SELECT 1 FROM students WHERE parcours_id = ?', [$del])->fetchColumn()) { flash('Suppression refusée : des étudiants suivent ce parcours.', 'err'); }
        else { q('DELETE FROM parcours WHERE id = ?', [$del]); flash('Parcours supprimé.'); }
        redirect('parcours.php');
    }
    $ancien = $v['departement_id'];
    $v['nom'] = champ($_POST, 'nom');
    $v['departement_id'] = (int) champ($_POST, 'departement_id');
    if ($v['nom'] === '' || mb_strlen($v['nom']) > 100) { $errors['nom'] = 'Obligatoire.'; }
    if (!q('SELECT 1 FROM departements WHERE id = ?', [$v['departement_id']])->fetchColumn()) { $errors['departement_id'] = 'Choisissez un département.'; }
    elseif ($id && $ancien != $v['departement_id'] && q('SELECT 1 FROM students WHERE parcours_id = ?', [$id])->fetchColumn()) { $errors['departement_id'] = 'Impossible : des étudiants suivent ce parcours.'; }
    if (!$errors) {
        $data = [$v['nom'], $v['departement_id']];
        if ($id) { q('UPDATE parcours SET nom = ?, departement_id = ? WHERE id = ?', [...$data, $id]); }
        else { q('INSERT INTO parcours (nom, departement_id) VALUES (?, ?)', $data); }
        flash('Parcours enregistré.');
        redirect('parcours.php');
    }
}
$rows = q('SELECT p.*, d.nom AS dep, (SELECT COUNT(*) FROM students s WHERE s.parcours_id = p.id) AS ns
    FROM parcours p JOIN departements d ON d.id = p.departement_id ORDER BY d.nom, p.nom')->fetchAll();
$title = 'Parcours';
require '../includes/header.php';
?>
<div class="scroll"><table>
<tr><th>Parcours</th><th>Département</th><th>Étudiants</th><th>Actions</th></tr>
<?php foreach ($rows as $p): ?>
<tr><td><?= e($p['nom']) ?></td><td><?= e($p['dep']) ?></td><td><?= $p['ns'] ?></td>
<td class="actions"><?php if (is_admin()): ?><a class="btn" href="?id=<?= $p['id'] ?>">Modifier</a>
<form method="post" onsubmit="return confirm('Supprimer ce parcours ?')"><?= csrf() ?><input type="hidden" name="id" value="<?= $p['id'] ?>"><button class="btn danger" name="action" value="supprimer">Supprimer</button></form><?php endif; ?></td></tr>
<?php endforeach; ?>
</table></div>
<?php if (is_admin()): ?>
<h2><?= $id ? 'Modifier' : 'Ajouter' ?> un parcours</h2>
<form method="post" class="card form">
  <?= csrf() ?>
  <label>Nom <input name="nom" value="<?= e($v['nom']) ?>" required><?= err($errors, 'nom') ?></label>
  <label>Département <select name="departement_id" required><option value="">—</option>
  <?php foreach (q('SELECT id, nom FROM departements ORDER BY nom') as $d): ?><option value="<?= $d['id'] ?>" <?= $v['departement_id'] == $d['id'] ? 'selected' : '' ?>><?= e($d['nom']) ?></option><?php endforeach; ?>
  </select><?= err($errors, 'departement_id') ?></label>
  <button class="btn primary">Enregistrer</button>
</form>
<?php endif; require '../includes/footer.php';
