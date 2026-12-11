<?php
require __DIR__ . '/config/database.php';
function h($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $nom = trim($_POST['nom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $filiere = trim($_POST['filiere'] ?? '');

    if ($action === 'save') {
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        if ($nom === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $filiere === '') {
            header('Location: index.php?message=' . urlencode('Veuillez remplir correctement tous les champs.') . '&type=error');
            exit;
        }
        try {
            if ($id) {
                $stmt = $pdo->prepare('UPDATE etudiants SET nom = ?, email = ?, filiere = ? WHERE id = ?');
                $stmt->execute([$nom, $email, $filiere, $id]);
                $message = 'Étudiant modifié avec succès.';
            } else {
                $stmt = $pdo->prepare('INSERT INTO etudiants (nom, email, filiere) VALUES (?, ?, ?)');
                $stmt->execute([$nom, $email, $filiere]);
                $message = 'Étudiant ajouté avec succès.';
            }
            header('Location: index.php?message=' . urlencode($message) . '&type=success');
            exit;
        } catch (PDOException $e) {
            header('Location: index.php?message=' . urlencode('Cet e-mail existe déjà ou une erreur SQL est survenue.') . '&type=error');
            exit;
        }
    }

    if ($action === 'delete') {
        $id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT);
        if ($id) {
            $stmt = $pdo->prepare('DELETE FROM etudiants WHERE id = ?');
            $stmt->execute([$id]);
        }
        header('Location: index.php?message=' . urlencode('Suppression effectuée.') . '&type=success');
        exit;
    }
}

$edit = null;
if (isset($_GET['edit']) && ctype_digit($_GET['edit'])) {
    $stmt = $pdo->prepare('SELECT * FROM etudiants WHERE id = ?');
    $stmt->execute([$_GET['edit']]);
    $edit = $stmt->fetch();
}
$search = trim($_GET['q'] ?? '');
if ($search !== '') {
    $stmt = $pdo->prepare('SELECT * FROM etudiants WHERE nom LIKE ? OR email LIKE ? OR filiere LIKE ? ORDER BY id DESC');
    $term = "%$search%";
    $stmt->execute([$term, $term, $term]);
    $etudiants = $stmt->fetchAll();
} else {
    $etudiants = $pdo->query('SELECT * FROM etudiants ORDER BY id DESC')->fetchAll();
}
$message = $_GET['message'] ?? '';
$type = $_GET['type'] ?? '';
?>
<!doctype html>
<html lang="fr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>TP01 · Gestion des étudiants</title><link rel="stylesheet" href="assets/style.css"></head>
<body><main class="container">
<header><div><div class="brand">PHP & MySQL · TP 01</div><h1>Gestion des étudiants</h1><p class="subtitle">Une interface CRUD simple : créer, consulter, modifier et supprimer.</p></div><span class="pill">PDO sécurisé</span></header>
<?php if ($message): ?><div class="alert <?= h($type) ?>"><?= h($message) ?></div><?php endif; ?>
<section class="grid">
<div class="card"><h2><?= $edit ? 'Modifier un étudiant' : 'Ajouter un étudiant' ?></h2>
<form method="post">
<input type="hidden" name="action" value="save"><input type="hidden" name="id" value="<?= h($edit['id'] ?? '') ?>">
<label for="nom">Nom complet</label><input id="nom" name="nom" required maxlength="100" value="<?= h($edit['nom'] ?? '') ?>" placeholder="Ex. Lina Amrani">
<label for="email">Adresse e-mail</label><input id="email" type="email" name="email" required maxlength="150" value="<?= h($edit['email'] ?? '') ?>" placeholder="nom@exemple.com">
<label for="filiere">Filière</label><input id="filiere" name="filiere" required maxlength="120" value="<?= h($edit['filiere'] ?? '') ?>" placeholder="Ex. Génie informatique">
<div class="actions" style="margin-top:18px"><button type="submit"><?= $edit ? 'Enregistrer les modifications' : 'Ajouter' ?></button><?php if ($edit): ?><a class="btn btn-light" href="index.php">Annuler</a><?php endif; ?></div>
</form></div>
<div class="card"><div class="actions" style="justify-content:space-between"><h2>Liste des étudiants</h2><span class="pill"><?= count($etudiants) ?> résultat(s)</span></div>
<form method="get" class="actions"><input name="q" value="<?= h($search) ?>" placeholder="Rechercher par nom, e-mail ou filière"><button type="submit">Rechercher</button><?php if ($search): ?><a class="btn btn-light" href="index.php">Effacer</a><?php endif; ?></form>
<div style="overflow-x:auto"><table><thead><tr><th>Nom</th><th>E-mail</th><th>Filière</th><th>Actions</th></tr></thead><tbody>
<?php foreach ($etudiants as $e): ?><tr><td><strong><?= h($e['nom']) ?></strong></td><td><?= h($e['email']) ?></td><td><?= h($e['filiere']) ?></td><td><div class="actions"><a class="btn btn-light btn-small" href="?edit=<?= (int)$e['id'] ?>">Modifier</a><form method="post" onsubmit="return confirm('Confirmer la suppression de cet étudiant ?')"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$e['id'] ?>"><button class="btn-danger btn-small" type="submit">Supprimer</button></form></div></td></tr><?php endforeach; ?>
<?php if (!$etudiants): ?><tr><td colspan="4" class="muted">Aucun étudiant trouvé.</td></tr><?php endif; ?>
</tbody></table></div></div></section><footer>TP 01 · CRUD </footer></main></body></html>
