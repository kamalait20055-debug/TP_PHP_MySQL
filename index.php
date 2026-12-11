<?php
session_start();
function h($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['pseudo'])) {
    $pseudo = trim($_POST['pseudo']);
    if ($pseudo === '' || mb_strlen($pseudo) > 30) $error = 'Le pseudonyme doit contenir entre 1 et 30 caractères.';
    else { $_SESSION['pseudo'] = $pseudo; header('Location: index.php'); exit; }
}
if (isset($_GET['change'])) { unset($_SESSION['pseudo']); header('Location: index.php'); exit; }
$pseudo = $_SESSION['pseudo'] ?? '';
?>
<!doctype html><html lang="fr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>TP03 · Mini Chat</title><link rel="stylesheet" href="assets/style.css"></head>
<body><main class="container" style="max-width:850px">
<header><div><div class="brand">PHP & MySQL · TP 03</div><h1>Le salon de discussion</h1><p class="subtitle">Un espace simple pour échanger des messages avec les autres utilisateurs.</p></div><span class="pill">Chat en direct</span></header>
<?php if ($pseudo === ''): ?>
<div class="card" style="max-width:520px;margin:0 auto"><h2>Bienvenue !</h2><p class="muted">Choisissez un pseudonyme avant d'entrer dans le salon.</p><?php if ($error): ?><div class="alert error"><?= h($error) ?></div><?php endif; ?><form method="post"><label for="pseudo">Votre pseudonyme</label><input id="pseudo" name="pseudo" maxlength="30" required placeholder="Ex. Kamal"><button style="margin-top:18px" type="submit">Entrer dans le salon</button></form></div>
<?php else: ?>
<div class="card">
<div class="actions" style="justify-content:space-between"><div><h2 style="margin:0">Discussion générale</h2><span class="muted">Connecté en tant que <strong><?= h($pseudo) ?></strong></span></div><a class="btn btn-light btn-small" href="?change=1">Changer de pseudo</a></div>
<div id="messages" aria-live="polite" style="height:390px;overflow-y:auto;background:#f8faff;border:1px solid var(--line);border-radius:12px;padding:15px;margin:18px 0"><p class="muted">Chargement des messages…</p></div>
<form id="send-form" class="actions"><input id="contenu" name="contenu" maxlength="500" required autocomplete="off" placeholder="Écrivez votre message…" style="flex:1"><button type="submit">Envoyer</button></form>
<div class="actions" style="justify-content:space-between;margin-top:12px"><span class="muted" id="status" style="font-size:13px">Actualisation automatique toutes les 3 secondes.</span><button class="btn-light btn-small" type="button" id="refresh">Actualiser</button></div>
</div>
<script>
const messagesBox = document.getElementById('messages');
const form = document.getElementById('send-form');
const input = document.getElementById('contenu');
const statusText = document.getElementById('status');
let lastSnapshot = '';
function escapeHtml(value) {
  return String(value).replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'}[c]));
}
async function loadMessages() {
  try {
    const response = await fetch('api/messages.php', {cache:'no-store'});
    if (!response.ok) throw new Error('Chargement impossible');
    const data = await response.json();
    const snapshot = JSON.stringify(data);
    if (snapshot !== lastSnapshot) {
      const nearBottom = messagesBox.scrollHeight - messagesBox.scrollTop - messagesBox.clientHeight < 70;
      messagesBox.innerHTML = data.length ? data.map(m => `
        <article style="padding:10px 12px;background:#fff;border:1px solid #e8edf5;border-radius:10px;margin-bottom:9px">
          <div style="display:flex;justify-content:space-between;gap:12px;flex-wrap:wrap">
            <strong>${escapeHtml(m.pseudonyme)}</strong><small class="muted">${escapeHtml(m.date_message)}</small>
          </div><div style="margin-top:5px;overflow-wrap:anywhere">${escapeHtml(m.contenu)}</div>
        </article>`).join('') : '<p class="muted">Aucun message pour le moment. Lancez la discussion !</p>';
      lastSnapshot = snapshot;
      if (nearBottom) messagesBox.scrollTop = messagesBox.scrollHeight;
    }
    statusText.textContent = 'Dernière actualisation : ' + new Date().toLocaleTimeString('fr-FR');
  } catch (e) { statusText.textContent = 'Erreur de connexion au serveur.'; }
}
form.addEventListener('submit', async event => {
  event.preventDefault();
  const contenu = input.value.trim();
  if (!contenu) return;
  const button = form.querySelector('button');
  button.disabled = true;
  try {
    const body = new URLSearchParams({contenu});
    const response = await fetch('api/send.php', {method:'POST', headers:{'Content-Type':'application/x-www-form-urlencoded'}, body});
    const result = await response.json();
    if (!response.ok || !result.ok) throw new Error(result.message || 'Envoi impossible');
    input.value = '';
    await loadMessages();
    messagesBox.scrollTop = messagesBox.scrollHeight;
  } catch (e) { statusText.textContent = e.message; }
  finally { button.disabled = false; input.focus(); }
});
document.getElementById('refresh').addEventListener('click', loadMessages);
loadMessages();
setInterval(loadMessages, 3000);
</script>
<?php endif; ?>
<footer>TP 03 </footer></main></body></html>
