<?php

// Script d'initialisation de la base de données SQLite
$databaseFile = __DIR__ . '/var/data/gestion_patrimoine.db';

try {
    // Supprimer le fichier de base de données s'il existe
    if (file_exists($databaseFile)) {
        unlink($databaseFile);
    }

    // Créer le répertoire si nécessaire
    $dbDir = dirname($databaseFile);
    if (!is_dir($dbDir)) {
        mkdir($dbDir, 0755, true);
    }

    // Connexion à la base de données
    $pdo = new PDO('sqlite:' . $databaseFile);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "Base de données initialisée avec succès.\n";

} catch (Exception $e) {
    echo "Erreur lors de l'initialisation: " . $e->getMessage() . "\n";
}
