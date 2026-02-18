<?php
require_once __DIR__ . '/database.php';

function getCharacterById($id) {
    $pdo = getPDO();
    $stmt = $pdo->prepare("SELECT * FROM `CHARACTER` WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}