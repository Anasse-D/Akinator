<?php
require_once __DIR__ . '/database.php';

function getLinksByQuestionId($questionId) {
    $pdo = getPDO();
    
    $stmt = $pdo->prepare("SELECT * FROM TREE_LINK WHERE question_id = ?");
    $stmt->execute([$questionId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getLinkById($linkId) {
    $pdo = getPDO();
    $stmt = $pdo->prepare("SELECT * FROM TREE_LINK WHERE id = ?");
    $stmt->execute([$linkId]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}