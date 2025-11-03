<?php

require_once __DIR__ . '/../vendor/autoload.php';

use Symfony\Component\Dotenv\Dotenv;

// Charger les variables d'environnement
$dotenv = new Dotenv();
$dotenv->load(__DIR__ . '/../.env');

// Connexion à la base de données
$host = $_ENV['DATABASE_HOST'] ?? '127.0.0.1';
$port = $_ENV['DATABASE_PORT'] ?? '3306';
$dbname = $_ENV['DATABASE_NAME'] ?? 'gestion_patrimoine';
$user = $_ENV['DATABASE_USER'] ?? 'root';
$password = $_ENV['DATABASE_PASSWORD'] ?? '';

try {
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4", $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "Connexion à la base de données réussie.\n";

    // Lire le fichier SQL
    $sqlFile = __DIR__ . '/../fixtures/test_data.sql';
    if (!file_exists($sqlFile)) {
        echo "Erreur: Le fichier $sqlFile n'existe pas.\n";
        exit(1);
    }

    $sql = file_get_contents($sqlFile);

    // Exécuter les requêtes SQL
    $pdo->exec($sql);

    echo "Données de test chargées avec succès!\n";

    // Vérifier les données insérées
    echo "\nVérification des données:\n";

    $tables = ['user', 'personne', 'proprietaire', 'locataire', 'bien', 'contrat', 'depense', 'revenu', 'document'];

    foreach ($tables as $table) {
        $stmt = $pdo->query("SELECT COUNT(*) FROM $table");
        $count = $stmt->fetchColumn();
        echo "- Table $table: $count enregistrements\n";
    }

} catch (PDOException $e) {
    echo "Erreur de base de données: " . $e->getMessage() . "\n";
    exit(1);
}
