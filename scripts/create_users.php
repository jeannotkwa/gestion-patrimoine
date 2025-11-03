<?php

require_once __DIR__ . '/../vendor/autoload.php';

use Symfony\Component\Dotenv\Dotenv;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;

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

    // Créer un hash de mot de passe manuellement
    $plainPassword = 'password';

    // Utiliser l'algorithme bcrypt par défaut de Symfony
    $hashedPassword = password_hash($plainPassword, PASSWORD_BCRYPT, ['cost' => 13]);

    echo "Mot de passe hashé: $hashedPassword\n";

    // Mettre à jour les utilisateurs avec le bon hash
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

    // Supprimer les utilisateurs existants
    $pdo->exec("DELETE FROM user WHERE email IN ('admin@patrimoine.com', 'proprietaire1@patrimoine.com', 'locataire1@patrimoine.com')");

    // Insérer les nouveaux utilisateurs avec le bon hash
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

    echo "\nUtilisateurs créés avec succès!\n";
    echo "Mot de passe pour tous les comptes: password\n\n";

    // Vérifier les utilisateurs
    $stmt = $pdo->query("SELECT email, roles, nom, prenom FROM user ORDER BY email");
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo "Liste des utilisateurs:\n";
    foreach ($users as $user) {
        echo "- {$user['email']} ({$user['nom']} {$user['prenom']}) - Rôles: {$user['roles']}\n";
    }

} catch (PDOException $e) {
    echo "Erreur de base de données: " . $e->getMessage() . "\n";
    exit(1);
}
