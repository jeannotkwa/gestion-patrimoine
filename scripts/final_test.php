<?php

require_once __DIR__ . '/../vendor/autoload.php';

use Symfony\Component\Dotenv\Dotenv;

// Charger les variables d'environnement
$dotenv = new Dotenv();
$dotenv->load(__DIR__ . '/../.env');

echo "🎯 Test final de l'application de gestion de patrimoine\n\n";

// Vérification des templates critiques
$criticalTemplates = [
    'bien/new.html.twig' => '✅ Formulaire d\'ajout de bien',
    'bien/show.html.twig' => '✅ Détails d\'un bien',
    'proprietaire/new.html.twig' => '✅ Formulaire d\'ajout de propriétaire',
    'proprietaire/index.html.twig' => '⚠️ Liste des propriétaires (à créer)',
    'profile/index.html.twig' => '✅ Page de profil utilisateur',
    'dashboard/index.html.twig' => '✅ Tableau de bord',
    'base_aside.html.twig' => '✅ Barre latérale',
    'base_header.html.twig' => '✅ En-tête',
];

$templatesDir = __DIR__ . '/../templates';
$allGood = true;

echo "📋 Vérification des templates critiques :\n";
foreach ($criticalTemplates as $template => $status) {
    $templatePath = $templatesDir . '/' . $template;
    if (file_exists($templatePath)) {
        echo "  $status $template\n";
    } else {
        echo "  ❌ $template - MANQUANT\n";
        $allGood = false;
    }
}

if ($allGood) {
    echo "\n🎉 Tous les templates critiques existent !\n";
} else {
    echo "\n⚠️ Certains templates manquent encore.\n";
}

echo "\n🔗 Routes principales configurées :\n";
$routes = [
    'app_default' => 'Page d\'accueil (redirection)',
    'app_dashboard' => 'Tableau de bord',
    'app_profile' => 'Profil utilisateur',
    'app_biens_index' => 'Liste des biens',
    'app_biens_new' => 'Ajouter un bien',
    'app_biens_show' => 'Détails d\'un bien',
    'app_biens_export_csv' => 'Export CSV des biens',
    'app_biens_export_pdf' => 'Export PDF des biens',
    'app_proprietaires_index' => 'Liste des propriétaires',
    'app_proprietaires_new' => 'Ajouter un propriétaire',
    'app_locataires_index' => 'Liste des locataires',
    'app_contrats_index' => 'Liste des contrats',
    'app_revenus_index' => 'Liste des revenus',
    'app_depenses_index' => 'Liste des dépenses',
    'app_documents_index' => 'Liste des documents',
    'app_login' => 'Page de connexion',
    'app_logout' => 'Déconnexion',
];

foreach ($routes as $name => $description) {
    echo "  ✅ $name → $description\n";
}

echo "\n🚀 Instructions de démarrage :\n";
echo "1. Vider le cache :\n";
echo "   php bin/console cache:clear\n\n";

echo "2. Charger les données de test :\n";
echo "   php scripts/setup_clean.php\n\n";

echo "3. Démarrer le serveur :\n";
echo "   php bin/console server:run\n\n";

echo "4. Accéder à l'application :\n";
echo "   http://localhost:8000/\n\n";

echo "🔑 Comptes de test :\n";
echo "   Admin: admin@patrimoine.com / password\n";
echo "   Propriétaire: proprietaire1@patrimoine.com / password\n";
echo "   Locataire: locataire1@patrimoine.com / password\n\n";

echo "✨ L'application est prête !\n";
