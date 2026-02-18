<?php
require_once __DIR__ . '/database.php';

function getQuestionById($id) {
    $pdo = getPDO();
    $stmt = $pdo->prepare("SELECT * FROM QUESTION WHERE id = ?"); 
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function getStartQuestion() {
    return getQuestionById(1); 
}

function getNextStep($currentQuestionId, $response) {
    $pdo = getPDO();
    $stmt = $pdo->prepare("SELECT next_question_id, character_id FROM TREE_LINK WHERE question_id = ? AND response = ?");
    $stmt->execute([$currentQuestionId, $response]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}