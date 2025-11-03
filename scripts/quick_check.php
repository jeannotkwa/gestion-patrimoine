<?php

require_once __DIR__ . '/../vendor/autoload.php';

use Symfony\Component\Dotenv\Dotenv;

// Charger les variables d'environnement
$dotenv = new Dotenv();
$dotenv->load(__DIR__ . '/../.env');

echo "🔍 Vérification rapide des templates essentiels...\n\n";

// Templates critiques qui doivent exister
$criticalTemplates = [
    'bien/new.html.twig' => 'Formulaire d\'ajout de bien',
    'bien/show.html.twig' => 'Détails d\'un bien',
    'proprietaire/new.html.twig' => 'Formulaire d\'ajout de propriétaire',
    'proprietaire/index.html.twig' => 'Liste des propriétaires',
    'locataire/index.html.twig' => 'Liste des locataires',
    'contrat/index.html.twig' => 'Liste des contrats',
    'revenu/index.html.twig' => 'Liste des revenus',
    'depense/index.html.twig' => 'Liste des dépenses',
    'document/index.html.twig' => 'Liste des documents',
];

$templatesDir = __DIR__ . '/../templates';
$allGood = true;

foreach ($criticalTemplates as $template => $description) {
    $templatePath = $templatesDir . '/' . $template;
    if (file_exists($templatePath)) {
        echo "✅ $template - $description\n";
    } else {
        echo "❌ $template - $description\n";
        $allGood = false;
    }
}

if ($allGood) {
    echo "\n🎉 Tous les templates critiques existent !\n";
    echo "🚀 L'application devrait fonctionner sans erreurs de templates.\n\n";

    echo "📋 Prochaines étapes :\n";
    echo "1. Vider le cache : php bin/console cache:clear\n";
    echo "2. Démarrer le serveur : php bin/console server:run\n";
    echo "3. Tester : http://localhost:8000/\n\n";

    echo "🔑 Comptes de test :\n";
    echo "   Admin: admin@patrimoine.com / password\n";
    echo "   Propriétaire: proprietaire1@patrimoine.com / password\n";
    echo "   Locataire: locataire1@patrimoine.com / password\n";
} else {
    echo "\n⚠️  Certains templates critiques manquent.\n";
    echo "📝 Créez les templates manquants pour éviter les erreurs.\n\n";
}

echo "📁 Répertoire des templates : $templatesDir\n";
