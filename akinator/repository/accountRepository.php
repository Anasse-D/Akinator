<?php
require_once __DIR__ . '/database.php';

function getUserInfo($id) {
    $pdo = getPDO();
    $stmt = $pdo->prepare("SELECT id, nickname, email FROM PLAYER WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}