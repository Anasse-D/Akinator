<?php
session_start();
require_once './repository/resultRepository.php';

$character = null;
$notFound = false;

if (isset($_SESSION['found_character'])) {
    $character = getCharacterById($_SESSION['found_character']);
} else {
   
    $notFound = true;
}


unset($_SESSION['current_question']);
unset($_SESSION['found_character']);

$template = 'result.phtml';
include './template/layout.phtml';

