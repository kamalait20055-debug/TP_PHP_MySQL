<?php
session_start();
function nouveauCaptcha() {
    $a = random_int(2, 9);
    $b = random_int(1, 9);
    $_SESSION['captcha_answer'] = (string)($a + $b);
    $_SESSION['captcha_question'] = "$a + $b = ?";
}
if (isset($_GET['refresh'])) {
    nouveauCaptcha();
    header('Location: index.php');
    exit;
}
if (empty($_SESSION['captcha_answer'])) nouveauCaptcha();

$errors = [];
$success = '';
$nom = '';
$email = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $answer = trim($_POST['captcha'] ?? '');

    if ($nom === '') $errors[] = 'Le nom est obligatoire.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Veuillez saisir une adresse e-mail valide.';
    if (!hash_equals($_SESSION['captcha_answer'], $answer)) $errors[] = 'Réponse CAPTCHA incorrecte. Un nouveau calcul a été généré.';

    if (!$errors) {
        $success = 'Formulaire validé. Merci, ' . htmlspecialchars($nom, ENT_QUOTES, 'UTF-8') . ' !';
        $nom = $email = '';
    }
    // Le défi est à usage unique : il est renouvelé après chaque tentative.
    nouveauCaptcha();
}
function h($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
?>
<!doctype html><html lang="fr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>TP02 · Vérification CAPTCHA</title><link rel="stylesheet" href="assets/style.css"></head>
<body><main class="container" style="max-width:680px">
<header><div><div class="brand">PHP & MySQL · TP 02</div><h1>Vérification CAPTCHA</h1><p class="subtitle">Un petit défi mathématique protège le formulaire contre les envois automatisés.</p></div><span class="pill">Session PHP</span></header>
<div class="card"><h2>Contactez-nous</h2>
<?php if ($success): ?><div class="alert success"><?= $success ?></div><?php endif; ?>
<?php if ($errors): ?><div class="alert error"><strong>Le formulaire n'a pas été validé :</strong><ul><?php foreach ($errors as $error): ?><li><?= h($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<form method="post" action="index.php">
<label for="nom">Votre nom</label><input id="nom" name="nom" required value="<?= h($nom) ?>" placeholder="Nom complet">
<label for="email">Votre e-mail</label><input id="email" type="email" name="email" required value="<?= h($email) ?>" placeholder="vous@exemple.com">
<label for="captcha">Résolvez ce calcul : <strong><?= h($_SESSION['captcha_question']) ?></strong></label>
<div class="actions"><input id="captcha" name="captcha" inputmode="numeric" required placeholder="Votre réponse"><a class="btn btn-light" href="?refresh=1" title="Générer un autre calcul">↻ Nouveau calcul</a></div>
<p class="muted" style="font-size:13px">Le résultat est stocké côté serveur dans la session et vérifié avant la validation.</p>
<button type="submit">Valider le formulaire</button>
</form></div><footer>TP 02 </footer></main></body></html>
