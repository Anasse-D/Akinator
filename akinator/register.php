<?php

ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();
require_once './repository/registerRepository.php';

$error = null;


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  
    $nickname = $_POST['nickname'] ?? $_POST['pseudo'] ?? ''; 
    $email = $_POST['email'];
    $password = $_POST['password'];

   
    if (empty($nickname) || empty($email) || empty($password)) {
        $error = "Tous les champs sont obligatoires, moussaillon !";
    }
    elseif (emailExists($email)) {
        $error = "Cet email est déjà utilisé par un autre pirate !";
    }
    else {
       
        createPlayer($nickname, $email, $password);
        
   
        header('Location: login.php');
        exit;
    }
}


$template = 'register.phtml';
include './template/layout.phtml';