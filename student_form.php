<?php
// Ajout et modification d'un étudiant
require '../includes/init.php';
user();
$id = (int) champ($_GET, 'id');
$s = $id ? q('SELECT * FROM students WHERE student_id = ?', [$id])->fetch() : false;
if ($id && !$s) { flash('Étudiant introuvable.', 'err'); redirect('students.php'); }

$champs = ['nom', 'prenom', 'date_naissance', 'sexe', 'email', 'telephone', 'departement_id', 'parcours_id', 'ville'];
$v = [];
foreach ($champs as $c) { $v[$c] = $s ? (string) $s[$c] : ''; }
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    foreach ($champs as $c) { $v[$c] = champ($_POST, $c); }
    // Le département ne change jamais : le matricule en dépend
    if ($s) { $v['departement_id'] = (string) $s['departement_id']; }

    foreach (['nom', 'prenom'] as $c) {
        if ($v[$c] === '' || mb_strlen($v[$c]) > 100) { $errors[$c] = 'Obligatoire (100 caractères maximum).'; }
    }
    $d = DateTime::createFromFormat('Y-m-d', $v['date_naissance']);
    if (!$d || $d->format('Y-m-d') !== $v['date_naissance'] || $d > new DateTime()) { $errors['date_naissance'] = 'Date invalide.'; }
    if (!in_array($v['sexe'], ['M', 'F'], true)) { $errors['sexe'] = 'Choisissez M ou F.'; }
    if (!filter_var($v['email'], FILTER_VALIDATE_EMAIL) || strlen($v['email']) > 150) { $errors['email'] = 'E-mail invalide.'; }
    elseif (q('SELECT 1 FROM students WHERE email = ? AND student_id <> ?', [$v['email'], $id])->fetchColumn()) { $errors['email'] = 'E-mail déjà utilisé.'; }
    if (!preg_match('/^\+?[0-9 ]{8,20}$/', $v['telephone'])) { $errors['telephone'] = 'Numéro invalide.'; }
    // Contrôle côté serveur : le parcours doit appartenir au département choisi
    if (!q('SELECT 1 FROM parcours WHERE id = ? AND departement_id = ?', [(int) $v['parcours_id'], (int) $v['departement_id']])->fetchColumn()) {
        $errors['parcours_id'] = 'Choisissez un parcours de ce département.';
    }
    // Ville : facultative, avec une longueur maximale
    if (mb_strlen($v['ville']) > 100) { $errors['ville'] = '100 caractères maximum.'; }

    $f = $_FILES['photo'] ?? null;
    $photoExt = null;
    if ($f && $f['error'] !== UPLOAD_ERR_NO_FILE) { [$photoExt, $msg] = photo_verifier($f); if ($msg) { $errors['photo'] = $msg; } }
    if (!$photoExt && empty($s['photo']) && !isset($errors['photo'])) { $errors['photo'] = 'La photo est obligatoire.'; }

    if (!$errors) {
        $data = array_values($v);
        $photo = $s['photo'] ?? null;
        if ($photoExt) { $photo = photo_enregistrer($f, $photoExt); photo_supprimer($s['photo'] ?? null); }
        $data[] = $photo;
        if ($s) {
            q('UPDATE students SET nom=?, prenom=?, date_naissance=?, sexe=?, email=?, telephone=?, departement_id=?, parcours_id=?, ville=?, photo=? WHERE student_id=?', [...$data, $id]);
            flash('Étudiant modifié.');
            redirect("student.php?id=$id");
        }
        // Si deux personnes inscrivent en même temps, la clé primaire bloque le doublon : on réessaie
        for ($essai = 0; $essai < 3; $essai++) {
            try {
                $pdo->beginTransaction();
                $mat = genererMatricule($pdo, (int) $v['departement_id']);
                q('INSERT INTO students (nom, prenom, date_naissance, sexe, email, telephone, departement_id, parcours_id, ville, photo, student_id) VALUES (?,?,?,?,?,?,?,?,?,?,?)', [...$data, $mat]);
                $pdo->commit();
                flash("Étudiant ajouté. Matricule : $mat");
                redirect("student.php?id=$mat");
            } catch (RuntimeException $ex) { // PDOException hérite de RuntimeException
                $pdo->rollBack();
                $errors['global'] = $ex->getMessage();
                if (!$ex instanceof PDOException) { break; }
            }
        }
    }
}

$deps = q('SELECT id, nom FROM departements ORDER BY nom')->fetchAll();
$parcours = q('SELECT id, nom, departement_id FROM parcours ORDER BY nom')->fetchAll();
$title = $s ? "Modifier l'étudiant $id" : 'Nouvel étudiant';
require '../includes/header.php';
?>
<form method="post" class="card form" enctype="multipart/form-data">
  <?= csrf() ?><?= err($errors, 'global') ?>
  <label>Nom <input name="nom" value="<?= e($v['nom']) ?>" required maxlength="100"><?= err($errors, 'nom') ?></label>
  <label>Prénom <input name="prenom" value="<?= e($v['prenom']) ?>" required maxlength="100"><?= err($errors, 'prenom') ?></label>
  <label>Date de naissance <input type="date" name="date_naissance" value="<?= e($v['date_naissance']) ?>" required><?= err($errors, 'date_naissance') ?></label>
  <label>Sexe <select name="sexe" required><option value="">—</option>
    <option <?= $v['sexe'] === 'M' ? 'selected' : '' ?>>M</option><option <?= $v['sexe'] === 'F' ? 'selected' : '' ?>>F</option></select><?= err($errors, 'sexe') ?></label>
  <label>E-mail <input type="email" name="email" value="<?= e($v['email']) ?>" required><?= err($errors, 'email') ?></label>
  <label>Téléphone <input name="telephone" value="<?= e($v['telephone']) ?>" required><?= err($errors, 'telephone') ?></label>
  <label>Ville <input name="ville" value="<?= e($v['ville']) ?>" maxlength="100"><?= err($errors, 'ville') ?></label>
  <label>Département <select name="departement_id" id="dep" required <?= $s ? 'disabled' : '' ?>><option value="">—</option>
    <?php foreach ($deps as $d): ?><option value="<?= $d['id'] ?>" <?= $v['departement_id'] == $d['id'] ? 'selected' : '' ?>><?= e($d['nom']) ?></option><?php endforeach; ?></select></label>
  <label>Parcours <select name="parcours_id" id="parcours" required><option value="">—</option>
    <?php foreach ($parcours as $p): ?><option value="<?= $p['id'] ?>" data-dep="<?= $p['departement_id'] ?>" <?= $v['parcours_id'] == $p['id'] ? 'selected' : '' ?>><?= e($p['nom']) ?></option><?php endforeach; ?></select><?= err($errors, 'parcours_id') ?></label>
  <label>Photo (JPG, PNG, WebP, 2 Mo max)
    <input type="file" name="photo" accept="image/jpeg,image/png,image/webp" <?= empty($s['photo']) ? 'required' : '' ?>><?= err($errors, 'photo') ?></label>
  <button class="btn primary">Enregistrer</button>
</form>
<script src="../assets/app.js"></script>
<?php require '../includes/footer.php';