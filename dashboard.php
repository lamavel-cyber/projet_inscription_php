<?php
require '../includes/init.php';
user();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();

    $action = champ($_POST, 'action');
    if (in_array($action, ['inscription', 'reinscription'], true)) {
        $studentId = (int) champ($_POST, 'student_id');
        $annee = champ($_POST, 'annee');
        $student = q('SELECT statut FROM students WHERE student_id = ?', [$studentId])->fetch();
        if (!$student) { flash('Choisissez un étudiant existant.', 'err'); }
        elseif ($student['statut'] !== 'actif') { flash("Restaurez l'étudiant avant de l'inscrire.", 'err'); }
        elseif (!annee_valide($annee)) { flash('Année invalide (exemple : 2027-2028).', 'err'); }
        elseif (q('SELECT 1 FROM inscriptions WHERE student_id = ? AND annee_academique = ?', [$studentId, $annee])->fetchColumn()) { flash('Déjà inscrit pour cette année.', 'err'); }
        else {
            $type = q('SELECT 1 FROM inscriptions WHERE student_id = ? LIMIT 1', [$studentId])->fetchColumn() ? 'reinscription' : 'inscription';
            if ($action !== $type) {
                flash($type === 'inscription' ? 'Choisissez « Inscrire » pour une première inscription.' : 'Choisissez « Réinscrire » pour cet étudiant.', 'err');
            } else {
                q('INSERT INTO inscriptions (student_id, annee_academique, type, statut) VALUES (?, ?, ?, ?)', [$studentId, $annee, $type, 'en_attente']);
                flash($type === 'inscription' ? 'Inscription enregistrée en attente de validation.' : 'Réinscription enregistrée en attente de validation.');
            }
        }
        redirect('dashboard.php?section=inscriptions#inscriptions');
    }

    require_admin();
    $inscription = (int) champ($_POST, 'inscription');
    $statut = champ($_POST, 'statut');
    if ($inscription > 0 && in_array($statut, ['validee', 'refusee'], true)) {
        $modifiee = q("UPDATE inscriptions SET statut = ? WHERE id = ? AND statut = 'en_attente'", [$statut, $inscription])->rowCount();
        flash($modifiee ? ($statut === 'validee' ? 'Inscription validée.' : 'Inscription refusée.') : 'Cette demande a déjà été traitée.', $modifiee ? 'ok' : 'err');
    }
    redirect('dashboard.php');
}

$title = 'Tableau de bord';
require '../includes/header.php';

$total = q("SELECT COUNT(*) FROM students WHERE statut = 'actif'")->fetchColumn();
$mois = q('SELECT COUNT(*) FROM students WHERE created_at >= ?', [date('Y-m-01')])->fetchColumn();
$attente = q("SELECT COUNT(*) FROM inscriptions WHERE statut = 'en_attente'")->fetchColumn();
$enAttente = q("SELECT i.id, i.annee_academique, i.type, s.student_id, s.nom, s.prenom,
        d.nom AS departement, p.nom AS parcours
    FROM inscriptions i
    JOIN students s ON s.student_id = i.student_id
    JOIN departements d ON d.id = s.departement_id
    JOIN parcours p ON p.id = s.parcours_id
    WHERE i.statut = 'en_attente'
    ORDER BY i.id DESC")->fetchAll();
$etudiants = q("SELECT student_id, nom, prenom FROM students WHERE statut = 'actif' ORDER BY nom, prenom")->fetchAll();
$parDep = q("SELECT d.nom, COUNT(s.student_id) AS n FROM departements d
    LEFT JOIN students s ON s.departement_id = d.id AND s.statut = 'actif' GROUP BY d.id, d.nom ORDER BY n DESC")->fetchAll();
$parPar = q("SELECT p.nom, COUNT(s.student_id) AS n FROM parcours p
    LEFT JOIN students s ON s.parcours_id = p.id AND s.statut = 'actif' GROUP BY p.id, p.nom ORDER BY n DESC")->fetchAll();
?>
<div class="stats">
  <div class="card"><b><?= $total ?></b> étudiants actifs</div>
  <div class="card"><b><?= $mois ?></b> inscrits ce mois</div>
  <div class="card"><b><?= $attente ?></b> inscriptions en attente</div>
</div>
<div id="inscriptions">
<h2>Inscrire un élève à une année scolaire</h2>
<form method="post" class="card form">
  <?= csrf() ?>
  <label>Élève <select name="student_id" required>
    <option value="">Choisir un élève</option>
    <?php foreach ($etudiants as $e): ?>
    <option value="<?= $e['student_id'] ?>"><?= e($e['nom'] . ' ' . $e['prenom']) ?> — <?= $e['student_id'] ?></option>
    <?php endforeach; ?>
  </select></label>
  <label>Année scolaire <input name="annee" value="<?= e(annee_courante()) ?>" placeholder="2027-2028" required></label>
  <button class="btn primary" name="action" value="inscription">Inscrire</button>
  <button class="btn" name="action" value="reinscription">Réinscrire</button>
</form>
<?php foreach (['inscription' => 'Inscriptions en attente', 'reinscription' => 'Réinscriptions en attente'] as $type => $heading): ?>
<h2><?= e($heading) ?></h2>
<div class="scroll"><table>
<tr><th>Matricule</th><th>Étudiant</th><th>Département</th><th>Parcours</th><th>Année</th><th>Statut</th><th>Actions</th></tr>
<?php $trouvee = false; ?>
<?php foreach ($enAttente as $i): ?>
<?php if ($i['type'] !== $type) { continue; } $trouvee = true; ?>
<tr>
  <td><?= $i['student_id'] ?></td>
  <td><a href="student.php?id=<?= $i['student_id'] ?>"><?= e($i['nom'] . ' ' . $i['prenom']) ?></a></td>
  <td><?= e($i['departement']) ?></td>
  <td><?= e($i['parcours']) ?></td>
  <td><?= e($i['annee_academique']) ?></td>
  <td>En attente</td>
  <td class="actions">
    <?php if (is_admin()): ?>
    <form method="post" onsubmit="return confirm('Valider ou refuser cette inscription ?')">
      <?= csrf() ?><input type="hidden" name="inscription" value="<?= $i['id'] ?>">
      <button class="btn" name="statut" value="validee">Valider</button>
      <button class="btn danger" name="statut" value="refusee">Refuser</button>
    </form>
    <?php else: ?>—<?php endif; ?>
  </td>
</tr>
<?php endforeach; ?>
<?php if (!$trouvee): ?><tr><td colspan="7">Aucune demande en attente.</td></tr><?php endif; ?>
</table></div>
<?php endforeach; ?>
</div>
<div class="cols">
<?php foreach (['Par département' => $parDep, 'Par parcours' => $parPar] as $t => $rows): ?>
  <div class="card"><h2><?= $t ?></h2>
  <?php foreach ($rows as $r): ?>
    <div class="line"><span><?= e($r['nom']) ?></span><span><?= $r['n'] ?></span></div>
    <div class="bar"><i style="width:<?= $total ? round($r['n'] / $total * 100) : 0 ?>%"></i></div>
  <?php endforeach; ?>
  </div>
<?php endforeach; ?>
</div>
<?php require '../includes/footer.php';
