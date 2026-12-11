<?php
require __DIR__ . '/../config/database.php';
header('Content-Type: application/json; charset=utf-8');
$messages = $pdo->query('SELECT id, pseudonyme, contenu, DATE_FORMAT(created_at, "%d/%m/%Y %H:%i:%s") AS date_message FROM messages ORDER BY id DESC LIMIT 50')->fetchAll();
echo json_encode(array_reverse($messages), JSON_UNESCAPED_UNICODE);
