<?php
function getPDO() {
   $host = 'db.3wa.io';
    $dbname = 'anassedemim_akinator';
    $username = 'anassedemim';
    $password = '0bc46d42f0db2def120adedeb015fc1c'; 
    
    try {
        $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    } catch (PDOException $e) {
        die("Erreur de connexion : " . $e->getMessage());
    }
    
    return $pdo;
}