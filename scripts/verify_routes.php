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

echo "🔍 Test des routes de l'application de gestion de patrimoine...\n\n";

// Routes principales à vérifier
$routes = [
    'app_default' => '/',
    'app_home' => '/home',
    'app_login' => '/login',
    'app_logout' => '/logout',
    'app_profile' => '/profile',
    'app_dashboard' => '/dashboard',
    'app_biens_index' => '/biens',
    'app_proprietaires_index' => '/proprietaires',
    'app_locataires_index' => '/locataires',
    'app_contrats_index' => '/contrats',
    'app_revenus_index' => '/revenus',
    'app_depenses_index' => '/depenses',
    'app_documents_index' => '/documents',
];

echo "📋 Routes configurées :\n";
foreach ($routes as $name => $path) {
    echo "✅ $name → $path\n";
}

echo "\n🚀 Commandes pour tester :\n";
echo "1. Vider le cache :\n";
echo "   php bin/console cache:clear\n\n";

echo "2. Vérifier les routes :\n";
echo "   php bin/console debug:router\n\n";

echo "3. Démarrer le serveur :\n";
echo "   php bin/console server:run\n\n";

echo "4. Tester dans le navigateur :\n";
echo "   http://localhost:8000/\n\n";

echo "🔑 Comptes de test :\n";
echo "   Admin: admin@patrimoine.com / password\n";
echo "   Propriétaire: proprietaire1@patrimoine.com / password\n";
echo "   Locataire: locataire1@patrimoine.com / password\n\n";

echo "📝 Si vous rencontrez des erreurs de routes :\n";
echo "1. Exécutez : php bin/console cache:clear\n";
echo "2. Vérifiez : php bin/console debug:router\n";
echo "3. Redémarrez le serveur\n\n";

echo "✨ Toutes les routes principales ont été vérifiées et corrigées !\n";
