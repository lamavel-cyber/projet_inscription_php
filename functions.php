<?php
// Exécute une requête préparée (protège contre l'injection SQL)
function q(string $sql, array $p = []): PDOStatement
{
    global $pdo;
    $st = $pdo->prepare($sql);
    $st->execute($p);
    return $st;
}
// Échappe le texte avant affichage (protège contre le XSS)
function e($v): string { return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8'); }

// Lit un champ envoyé par un formulaire ou l'URL, toujours sous forme de texte
function champ(array $src, string $k): string
{
    return isset($src[$k]) && is_string($src[$k]) ? trim($src[$k]) : '';
}
function redirect(string $url): never { header("Location: $url"); exit; }
function flash(string $msg, string $type = 'ok'): void { $_SESSION['flash'] = [$type, $msg]; }

// Jeton CSRF : empêche un autre site d'envoyer un formulaire à notre place
function csrf(): string
{
    $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
    return '<input type="hidden" name="csrf" value="' . $_SESSION['csrf'] . '">';
}
function check_csrf(): void
{
    if (!hash_equals($_SESSION['csrf'] ?? '', champ($_POST, 'csrf'))) {
        http_response_code(403);
        exit('Formulaire expiré. Revenez en arrière et rechargez la page.');
    }
}

// Le rôle est relu dans la base : un compte supprimé perd tout de suite son accès
function user(): array
{
    static $u = null;
    if ($u === null) {
        $u = q('SELECT id, nom, role, photo FROM users WHERE id = ?', [$_SESSION['user_id'] ?? 0])->fetch();
        if (!$u) { redirect('../login.php'); }
    }
    return $u;
}
function is_admin(): bool { return user()['role'] === 'admin'; }
function require_admin(): void
{
    if (!is_admin()) { flash("Action réservée à l'administrateur.", 'err'); redirect('dashboard.php'); }
}

// Matricule = préfixe du département (2 chiffres) + numéro d'ordre (3 chiffres)
function genererMatricule(PDO $pdo, int $departementId): int
{
    $st = $pdo->prepare('SELECT prefixe FROM departements WHERE id = ?');
    $st->execute([$departementId]);
    $prefixe = $st->fetchColumn();
    if ($prefixe === false) { throw new RuntimeException('Département introuvable.'); }
    $debut = (int) $prefixe * 1000;

    // MAX et non COUNT(*) : le résultat reste juste après une suppression
    $st = $pdo->prepare('SELECT MAX(student_id) FROM students WHERE departement_id = ?');
    $st->execute([$departementId]);
    $dernier = $st->fetchColumn();

    if ($dernier === null) { return $debut; }
    if ((int) $dernier >= $debut + 999) { throw new RuntimeException('Département complet.'); }
    return (int) $dernier + 1;
}

function annee_valide(string $a): bool
{
    return preg_match('/^(\d{4})-(\d{4})$/', $a, $m) === 1 && (int) $m[2] === (int) $m[1] + 1;
}
function annee_courante(): string
{
    $y = (int) date('Y') - (date('n') < 8 ? 1 : 0);
    return $y . '-' . ($y + 1);
}
// Message d'erreur sous un champ
function err(array $errors, string $k): string
{
    return isset($errors[$k]) ? '<small class="error">' . e($errors[$k]) . '</small>' : '';
}
function photo_verifier(array $f): array
{
    if ($f['error'] !== UPLOAD_ERR_OK) { return [null, 'Téléversement échoué.']; }
    if ($f['size'] > 2 * 1024 * 1024) { return [null, 'Photo trop lourde (2 Mo maximum).']; }
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
    $ok = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    if (!isset($ok[$mime]) || !@getimagesize($f['tmp_name'])) { return [null, 'Formats acceptés : JPG, PNG, WebP.']; }
    return [$ok[$mime], null];
}
function photo_enregistrer(array $f, string $ext): string
{
    $nom = bin2hex(random_bytes(8)) . '.' . $ext;
    move_uploaded_file($f['tmp_name'], __DIR__ . '/../uploads/' . $nom);
    return $nom;
}
function photo_supprimer(?string $nom): void
{
    if ($nom && preg_match('/^[a-f0-9]{16}\.(jpg|png|webp)$/', $nom)) { @unlink(__DIR__ . '/../uploads/' . $nom); }
}
function avatar(array $s, string $classe = ''): string
{
    if (!empty($s['photo'])) { return '<img class="avatar ' . $classe . '" src="../uploads/' . e($s['photo']) . '" alt="">'; }
    $ini = mb_strtoupper(mb_substr($s['prenom'], 0, 1) . mb_substr($s['nom'], 0, 1));
    return '<span class="avatar ' . $classe . '">' . e($ini) . '</span>';
}
function avatar_user(array $u, string $classe = ''): string
{
    if (!empty($u['photo'])) { return '<img class="avatar ' . $classe . '" src="../uploads/' . e($u['photo']) . '" alt="Photo de ' . e($u['nom']) . '">'; }
    return '<span class="avatar ' . $classe . '">' . e(mb_strtoupper(mb_substr($u['nom'], 0, 1))) . '</span>';
}