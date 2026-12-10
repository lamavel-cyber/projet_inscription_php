<?php
// Liste des étudiants : recherche, filtre, tri, pagination, export CSV, archivage, suppression
require '../includes/init.php';
user();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $id = (int) champ($_POST, 'id');
    $action = champ($_POST, 'action');
    if ($action === 'archiver') {
        q("UPDATE students SET statut = 'archive' WHERE student_id = ?", [$id]);
        flash('Étudiant archivé : son matricule reste réservé.');
    } elseif ($action === 'restaurer') {
        q("UPDATE students SET statut = 'actif' WHERE student_id = ?", [$id]);
        flash('Étudiant restauré.');
    } elseif ($action === 'supprimer') {
        require_admin();
         photo_supprimer(q('SELECT photo FROM students WHERE student_id = ?', [$id])->fetchColumn() ?: null);
        q('DELETE FROM students WHERE student_id = ?', [$id]);
        flash('Étudiant supprimé définitivement.');
    }
    redirect('students.php');
}

$search = champ($_GET, 'q');
$dep = (int) champ($_GET, 'dep');
$statut = champ($_GET, 'statut') === 'archive' ? 'archive' : 'actif';
// Liste blanche : on ne place jamais le texte de l'utilisateur dans ORDER BY
$tris = ['matricule' => 's.student_id', 'nom' => 's.nom, s.prenom', 'dep' => 'd.nom'];
$tri = isset($tris[champ($_GET, 'tri')]) ? champ($_GET, 'tri') : 'matricule';

$where = 'WHERE s.statut = ?';
$params = [$statut];
if ($search !== '') {
    $where .= ' AND (s.nom LIKE ? OR s.prenom LIKE ? OR CAST(s.student_id AS CHAR) LIKE ?)';
    array_push($params, "%$search%", "%$search%", "%$search%");
}
if ($dep) { $where .= ' AND s.departement_id = ?'; $params[] = $dep; }

$from = "FROM students s JOIN departements d ON d.id = s.departement_id JOIN parcours p ON p.id = s.parcours_id $where";
$select = "SELECT s.*, d.nom AS dep, p.nom AS parcours $from ORDER BY {$tris[$tri]}";

if (champ($_GET, 'export') === 'csv') {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="etudiants.csv"');
    $out = fopen('php://output', 'w');
    fwrite($out, "\xEF\xBB\xBF"); // pour les accents dans Excel
    fputcsv($out, ['Matricule', 'Nom', 'Prénom', 'E-mail', 'Département', 'Parcours'], ';', '"', '');
    foreach (q($select, $params) as $s) {
        $ligne = [$s['student_id'], $s['nom'], $s['prenom'], $s['email'], $s['dep'], $s['parcours']];
        // Neutralise les formules qu'Excel exécuterait
        $ligne = array_map(fn($v) => preg_match('/^[=+\-@]/', (string) $v) ? "'$v" : $v, $ligne);
        fputcsv($out, $ligne, ';', '"', '');
    }
    exit;
}

$parPage = 10;
$total = (int) q("SELECT COUNT(*) $from", $params)->fetchColumn();
$pages = max(1, (int) ceil($total / $parPage));
$num = min($pages, max(1, (int) champ($_GET, 'p')));
$rows = q("$select LIMIT $parPage OFFSET " . ($num - 1) * $parPage, $params)->fetchAll();
$query = ['q' => $search, 'dep' => $dep, 'statut' => $statut, 'tri' => $tri];
$url = fn(array $x) => 'students.php?' . e(http_build_query($x + $query));

$title = 'Étudiants';
require '../includes/header.php';
?>
<p><a class="btn primary" href="student_form.php">+ Nouvel étudiant</a>
   <a class="btn" href="<?= $url(['export' => 'csv']) ?>">Exporter CSV</a></p>
<form class="filters">
  <input name="q" value="<?= e($search) ?>" placeholder="Nom ou matricule">
  <select name="dep"><option value="0">Tous les départements</option>
  <?php foreach (q('SELECT id, nom FROM departements ORDER BY nom') as $d): ?>
    <option value="<?= $d['id'] ?>" <?= $dep === (int) $d['id'] ? 'selected' : '' ?>><?= e($d['nom']) ?></option>
  <?php endforeach; ?></select>
  <select name="statut"><option value="actif">Actifs</option><option value="archive" <?= $statut === 'archive' ? 'selected' : '' ?>>Archivés</option></select>
  <button class="btn">Filtrer</button>
</form>
<p><?= $total ?> résultat(s)</p>
<div class="scroll"><table>
<tr><th></th><th><a href="<?= $url(['tri' => 'matricule']) ?>">Matricule</a></th><th><a href="<?= $url(['tri' => 'nom']) ?>">Nom</a></th>
<th><a href="<?= $url(['tri' => 'dep']) ?>">Département</a></th><th>Parcours</th><th>Actions</th></tr>
<?php foreach ($rows as $s): $id = $s['student_id']; ?>
<tr><td><?= avatar($s) ?></td><td><?= $id ?></td><td><?= e($s['nom'] . ' ' . $s['prenom']) ?></td><td><?= e($s['dep']) ?></td><td><?= e($s['parcours']) ?></td>
<td class="actions">
  <a class="btn" href="student.php?id=<?= $id ?>">Détail</a>
  <a class="btn" href="student_form.php?id=<?= $id ?>">Modifier</a>
  <form method="post" onsubmit="return confirm('Confirmer ?')">
    <?= csrf() ?><input type="hidden" name="id" value="<?= $id ?>">
    <button class="btn" name="action" value="<?= $statut === 'actif' ? 'archiver' : 'restaurer' ?>"><?= $statut === 'actif' ? 'Archiver' : 'Restaurer' ?></button>
    <?php if (is_admin()): ?><button class="btn danger" name="action" value="supprimer">Supprimer</button><?php endif; ?>
  </form>
</td></tr>
<?php endforeach; ?>
</table></div>
<p class="pager"><?php for ($i = 1; $i <= $pages; $i++): ?><a class="btn <?= $i === $num ? 'primary' : '' ?>" href="<?= $url(['p' => $i]) ?>"><?= $i ?></a> <?php endfor; ?></p>
<?php require '../includes/footer.php';
