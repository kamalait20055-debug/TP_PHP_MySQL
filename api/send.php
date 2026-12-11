<?php
session_start();
require __DIR__ . '/../config/database.php';
header('Content-Type: application/json; charset=utf-8');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405); echo json_encode(['ok'=>false,'message'=>'Méthode non autorisée.']); exit;
}
$contenu = trim($_POST['contenu'] ?? '');
$pseudo = $_SESSION['pseudo'] ?? '';
if ($pseudo === '' || $contenu === '' || mb_strlen($contenu) > 500) {
    http_response_code(422); echo json_encode(['ok'=>false,'message'=>'Message invalide ou pseudonyme manquant.']); exit;
}
$stmt = $pdo->prepare('INSERT INTO messages (pseudonyme, contenu) VALUES (?, ?)');
$stmt->execute([$pseudo, $contenu]);
echo json_encode(['ok'=>true]);
