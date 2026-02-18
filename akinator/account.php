<?php
session_start();
require_once './repository/accountRepository.php';
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user = getUserInfo($_SESSION['user_id']);

$template = 'account.phtml';
include './template/layout.phtml';