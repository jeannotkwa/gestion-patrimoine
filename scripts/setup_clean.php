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

    echo "🔗 Connexion à la base de données réussie.\n\n";

    // 1. Nettoyer toutes les tables dans le bon ordre (respectant les contraintes de clés étrangères)
    echo "🧹 Nettoyage des tables existantes...\n";

    $tables = [
        'document',
        'revenu',
        'depense',
        'contrat',
        'bien_proprietaire',
        'bien',
        'locataire',
        'proprietaire',
        'personne',
        'user'
    ];

    foreach ($tables as $table) {
        $stmt = $pdo->query("SELECT COUNT(*) FROM $table");
        $count = $stmt->fetchColumn();
        if ($count > 0) {
            $pdo->exec("DELETE FROM $table");
            echo "✅ Table $table nettoyée ($count enregistrements supprimés)\n";
        } else {
            echo "ℹ️  Table $table déjà vide\n";
        }
    }

    // 2. Réinitialiser les auto-incréments
    echo "\n🔄 Réinitialisation des auto-incréments...\n";
    foreach ($tables as $table) {
        $pdo->exec("ALTER TABLE $table AUTO_INCREMENT = 1");
        echo "✅ Auto-incréments réinitialisés pour $table\n";
    }

    // 3. Créer les utilisateurs avec mots de passe hashés
    echo "\n👤 Création des utilisateurs...\n";

    $plainPassword = 'password';
    $hashedPassword = password_hash($plainPassword, PASSWORD_BCRYPT, ['cost' => 13]);

    $users = [
        [
            'email' => 'admin@patrimoine.com',
            'roles' => '["ROLE_ADMIN"]',
            'nom' => 'Administrateur',
            'prenom' => 'Système',
            'telephone' => '0123456789'
        ],
        [
            'email' => 'proprietaire1@patrimoine.com',
            'roles' => '["ROLE_PROPRIETAIRE"]',
            'nom' => 'Dupont',
            'prenom' => 'Jean',
            'telephone' => '0123456788'
        ],
        [
            'email' => 'locataire1@patrimoine.com',
            'roles' => '["ROLE_LOCATAIRE"]',
            'nom' => 'Martin',
            'prenom' => 'Sophie',
            'telephone' => '0123456787'
        ]
    ];

    $stmt = $pdo->prepare("
        INSERT INTO user (email, roles, password, nom, prenom, telephone, actif, created_at)
        VALUES (:email, :roles, :password, :nom, :prenom, :telephone, 1, NOW())
    ");

    foreach ($users as $userData) {
        $stmt->execute([
            ':email' => $userData['email'],
            ':roles' => $userData['roles'],
            ':password' => $hashedPassword,
            ':nom' => $userData['nom'],
            ':prenom' => $userData['prenom'],
            ':telephone' => $userData['telephone']
        ]);
        echo "✅ Utilisateur créé: {$userData['email']}\n";
    }

    // 4. Charger les autres données de test
    echo "\n📊 Chargement des données de test...\n";

    // Lire le fichier SQL modifié (sans les utilisateurs)
    $sqlFile = __DIR__ . '/../fixtures/test_data.sql';
    $sql = file_get_contents($sqlFile);

    // Exécuter les requêtes SQL
    $pdo->exec($sql);

    echo "✅ Données de test chargées avec succès!\n";

    // 5. Vérifier les données
    echo "\n📋 Vérification des données:\n";

    $tables = ['user', 'personne', 'proprietaire', 'locataire', 'bien', 'contrat', 'depense', 'revenu', 'document'];

    foreach ($tables as $table) {
        $stmt = $pdo->query("SELECT COUNT(*) FROM $table");
        $count = $stmt->fetchColumn();
        echo "- Table $table: $count enregistrements\n";
    }

    echo "\n🎉 Configuration terminée avec succès!\n\n";
    echo "🔑 Comptes de test disponibles:\n";
    echo "👤 Admin: admin@patrimoine.com / password\n";
    echo "👤 Propriétaire: proprietaire1@patrimoine.com / password\n";
    echo "👤 Locataire: locataire1@patrimoine.com / password\n\n";

    echo "🌐 Accès à l'application:\n";
    echo "http://localhost:8000/\n\n";

    echo "🚀 Pour démarrer l'application:\n";
    echo "php bin/console server:run\n";
    echo "npm run dev (dans un autre terminal)\n";

} catch (PDOException $e) {
    echo "❌ Erreur de base de données: " . $e->getMessage() . "\n";
    echo "Détails de l'erreur:\n";
    echo "Code: " . $e->getCode() . "\n";
    echo "Fichier: " . $e->getFile() . ":" . $e->getLine() . "\n";
    exit(1);
}
