<?php

require_once __DIR__ . '/../vendor/autoload.php';

use Symfony\Component\Dotenv\Dotenv;
use Symfony\Component\Routing\Matcher\UrlMatcher;
use Symfony\Component\Routing\RequestContext;
use Symfony\Component\Routing\RouteCollection;
use Symfony\Component\Console\Application;
use Symfony\Component\Console\Input\ArrayInput;
use Symfony\Component\Console\Output\ConsoleOutput;

// Charger les variables d'environnement
$dotenv = new Dotenv();
$dotenv->load(__DIR__ . '/../.env');

echo "Test des routes de l'application...\n\n";

// Tester les commandes Symfony
$application = new Application();

// Test des routes principales
$commands = [
    'debug:router' => 'Vérifier les routes disponibles',
    'cache:clear' => 'Vider le cache',
    'doctrine:mapping:info' => 'Vérifier les entités Doctrine',
];

foreach ($commands as $command => $description) {
    echo "🔍 $description...\n";
    try {
        $input = new ArrayInput(['command' => $command]);
        $output = new ConsoleOutput();
        $application->setAutoExit(false);
        $exitCode = $application->run($input, $output);

        if ($exitCode === 0) {
            echo "✅ $command: OK\n";
        } else {
            echo "❌ $command: Erreur (code $exitCode)\n";
        }
    } catch (Exception $e) {
        echo "❌ $command: " . $e->getMessage() . "\n";
    }
    echo "\n";
}

echo "Routes principales à tester :\n";
echo "📍 http://localhost:8000/ (redirige vers login si non authentifié)\n";
echo "📍 http://localhost:8000/login (page de connexion)\n";
echo "📍 http://localhost:8000/dashboard (nécessite authentification)\n";
echo "📍 http://localhost:8000/register (inscription)\n\n";

echo "Comptes de test :\n";
echo "👤 Admin: admin@patrimoine.com / password\n";
echo "👤 Propriétaire: proprietaire1@patrimoine.com / password\n";
echo "👤 Locataire: locataire1@patrimoine.com / password\n\n";

echo "Pour démarrer l'application :\n";
echo "🚀 php bin/console server:run\n";
echo "🚀 npm run dev (dans un autre terminal)\n";
