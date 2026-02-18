<?php
// On affiche toutes les erreurs PHP
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

echo "<h1>🔍 Diagnostic Akinator</h1>";

// 1. Test des fichiers
echo "<h2>1. Vérification des fichiers</h2>";
$files = [
    'utils/db.php',
    'repository/QuestionRepository.php',
    'repository/TreeLinkRepository.php'
];

foreach ($files as $file) {
    if (file_exists($file)) {
        echo "<p style='color:green'>✅ Fichier trouvé : $file</p>";
    } else {
        echo "<p style='color:red; font-weight:bold;'>❌ Fichier MANQUANT : $file (Vérifie tes dossiers !)</p>";
    }
}

// 2. Test de la connexion DB
echo "<h2>2. Connexion Base de Données</h2>";
try {
    require_once 'utils/db.php';
    $pdo = getPDO();
    echo "<p style='color:green'>✅ Connexion réussie à la base de données !</p>";
} catch (Exception $e) {
    echo "<p style='color:red; font-weight:bold;'>❌ Erreur de connexion : " . $e->getMessage() . "</p>";
    echo "<p>Vérifie ton fichier utils/db.php (nom de la base, root, mot de passe).</p>";
    die(); // On arrête là si pas de DB
}

// 3. Test des Données
echo "<h2>3. Vérification des Données</h2>";

// Test Questions
$stmt = $pdo->query("SELECT count(*) as total FROM QUESTION");
$countQ = $stmt->fetchColumn();
echo "<p>Nombre de questions : <strong>$countQ</strong> " . ($countQ > 0 ? "✅" : "❌ (La table est vide !)") . "</p>";

// Test Liens
$stmt = $pdo->query("SELECT count(*) as total FROM TREE_LINK");
$countL = $stmt->fetchColumn();
echo "<p>Nombre de liens (réponses) : <strong>$countL</strong> " . ($countL > 0 ? "✅" : "❌ (La table est vide !)") . "</p>";

// Test Première question
$stmt = $pdo->query("SELECT * FROM QUESTION WHERE is_start = 1");
$first = $stmt->fetch();
if ($first) {
    echo "<p style='color:green'>✅ Première question trouvée : " . htmlspecialchars($first['sentence']) . "</p>";
} else {
    echo "<p style='color:red'>❌ Aucune question de départ (is_start = 1) trouvée !</p>";
}

echo "<hr><h3>Si tout est vert, va sur <a href='index.php'>index.php</a> et dis-moi ce qui se passe.</h3>";
?>