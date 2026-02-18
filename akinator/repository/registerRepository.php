<?php
require_once __DIR__ . '/database.php';

function emailExists($email) {
    $pdo = getPDO();
    $sql = "SELECT id FROM PLAYER WHERE email = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$email]);
    return $stmt->fetch();
}

function createPlayer($nickname, $email, $password) {
    $pdo = getPDO();
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $sql = "INSERT INTO PLAYER (nickname, email, password) VALUES (?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$nickname, $email, $hash]);
}