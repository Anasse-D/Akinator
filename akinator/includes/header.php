<?php
session_start();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Akinator Pirate</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <nav>
        <ul>
            <li><a href="index.php">Accueil</a></li>
            
            <?php if (isset($_SESSION['user_id'])): ?>
                <li><a href="quiz.php">Jouer</a></li>
                <li><a href="account.php">Mon Compte</a></li>
                <li><a href="logout.php">Se déconnecter</a></li>
                <li style="float:right">Bonjour, <?= htmlspecialchars($_SESSION['username']) ?></li>
            <?php else: ?>
                <li><a href="quiz.php">Jouer (Invité)</a></li>
                <li><a href="login.php">Connexion</a></li>
                <li><a href="register.php">Inscription</a></li>
            <?php endif; ?>
        </ul>
    </nav>
    <div class="container">