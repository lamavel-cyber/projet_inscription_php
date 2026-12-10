<?php
// Fiche d'un étudiant : détail, historique et réinscription
require '../includes/init.php';
user();
$id = (int) champ($_GET, 'id');
$s = q('SELECT s.*, d.nom AS dep, p.nom AS parcours FROM students s
    JOIN departements d ON d.id = s.departement_id JOIN parcours p ON p.id = s.parcours_id WHERE s.student_id = ?', [$id])->fetch();
if (!$s) { flash('Étudiant introuvable.', 'err'); redirect('students.php'); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    if (in_array(champ($_POST, 'action'), ['inscrire', 'reinscrire'], true)) {
        $annee = champ($_POST, 'annee');
        if ($s['statut'] !== 'actif') { flash("Restaurez l'étudiant avant de le réinscrire.", 'err'); }
        elseif (!annee_valide($annee)) { flash('Année invalide (exemple : 2027-2028).', 'err'); }
        elseif (q('SELECT 1 FROM inscriptions WHERE student_id = ? AND annee_academique = ?', [$id, $annee])->fetchColumn()) { flash('Déjà inscrit pour cette année.', 'err'); }
        else {
            $type = q('SELECT 1 FROM inscriptions WHERE student_id = ? LIMIT 1', [$id])->fetchColumn() ? 'reinscription' : 'inscription';
            q('INSERT INTO inscriptions (student_id, annee_academique, type, statut) VALUES (?, ?, ?, ?)', [$id, $annee, $type, 'en_attente']);
            flash($type === 'inscription' ? 'Inscription enregistrée en attente de validation.' : 'Réinscription enregistrée en attente de validation.');
        }
    } else {
        require_admin();
        $statut = champ($_POST, 'statut');
        if (in_array($statut, ['validee', 'refusee'], true)) {
            $modifiee = q("UPDATE inscriptions SET statut = ? WHERE id = ? AND student_id = ? AND statut = 'en_attente'", [$statut, (int) champ($_POST, 'inscription'), $id])->rowCount();
            flash($modifiee ? 'Statut mis à jour.' : 'Cette demande a déjà été traitée.', $modifiee ? 'ok' : 'err');
        }
    }
    redirect("student.php?id=$id");
}
$hist = q('SELECT * FROM inscriptions WHERE student_id = ? ORDER BY annee_academique DESC', [$id])->fetchAll();
$suivante = annee_courante();
if ($hist) { $y = (int) substr($hist[0]['annee_academique'], 5); $suivante = $y . '-' . ($y + 1); }

$title = $s['nom'] . ' ' . $s['prenom'];
require '../includes/header.php';
?>
<div class="card">
 <p><?= avatar($s, 'grand') ?></p>  
  <p><b class="mat"><?= $id ?></b> <?= $s['statut'] === 'archive' ? '(archivé)' : '' ?></p>
  <p>Né(e) le <?= e(date('d/m/Y', strtotime($s['date_naissance']))) ?> · Sexe : <?= e($s['sexe']) ?></p>
  <p><?= e($s['email']) ?> · <?= e($s['telephone']) ?></p>
  <p>Ville : <?= e($s['ville'] ?: 'non renseignée') ?></p>
  <p><?= e($s['dep']) ?> — <?= e($s['parcours']) ?></p>
  <p class="noprint"><a class="btn" href="student_form.php?id=<?= $id ?>">Modifier</a> <button class="btn" onclick="print()">Imprimer la fiche</button></p>
</div>
<h2>Historique des inscriptions</h2>
<div class="scroll"><table>
<tr><th>Année</th><th>Type</th><th>Statut</th><th class="noprint">Validation</th></tr>
<?php foreach ($hist as $h): ?>
<tr><td><?= e($h['annee_academique']) ?></td><td><?= e($h['type']) ?></td><td><?= e(str_replace('_', ' ', $h['statut'])) ?></td>
<td class="noprint"><?php if (is_admin() && $h['statut'] === 'en_attente'): ?><form method="post">
  <?= csrf() ?><input type="hidden" name="inscription" value="<?= $h['id'] ?>">
  <button class="btn" name="statut" value="validee">Valider</button> <button class="btn danger" name="statut" value="refusee">Refuser</button>
</form><?php endif; ?></td></tr>
<?php endforeach; ?>
</table></div>
<form method="post" class="filters noprint">
  <?= csrf() ?>
  <input name="annee" value="<?= e($suivante) ?>" required>
  <button class="btn primary" name="action" value="inscrire"><?= $hist ? 'Réinscrire' : 'Inscrire pour cette année' ?></button>
</form>
<?php require '../includes/footer.php';