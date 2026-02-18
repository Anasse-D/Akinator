<?php
session_start();
require_once './repository/questionRepository.php';

if (!isset($_SESSION['current_question'])) {
    $firstQ = getStartQuestion();
    if ($firstQ) {
        $_SESSION['current_question'] = $firstQ['id'];
        $question = $firstQ;
    } else {
        $question = null;
        $_SESSION['current_question'] = null;
    }
} else {
    $question = getQuestionById($_SESSION['current_question']);
    if (!$question) {
        $_SESSION['current_question'] = null;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['response'])) {
    
    $nextStep = getNextStep($_SESSION['current_question'], $_POST['response']);

    if ($nextStep) {
        if (!empty($nextStep['character_id'])) {
            $_SESSION['found_character'] = $nextStep['character_id'];
            header('Location: result.php');
            exit;
        } elseif (!empty($nextStep['next_question_id'])) {
            $_SESSION['current_question'] = $nextStep['next_question_id'];
            header('Location: quiz.php');
            exit;
        }
    }
    
    header('Location: quiz.php');
    exit;
}

$template = 'quiz.phtml';
include './template/layout.phtml';