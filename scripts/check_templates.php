<?php

require_once __DIR__ . '/../vendor/autoload.php';

use Symfony\Component\Dotenv\Dotenv;

// Charger les variables d'environnement
$dotenv = new Dotenv();
$dotenv->load(__DIR__ . '/../.env');

echo "🔍 Vérification des templates manquants...\n\n";

// Templates requis par les contrôleurs web
$requiredTemplates = [
    'bien/index.html.twig' => 'Liste des biens',
    'bien/new.html.twig' => 'Ajouter un bien',
    'bien/show.html.twig' => 'Détails d\'un bien',
    'bien/edit.html.twig' => 'Modifier un bien',
    'proprietaire/index.html.twig' => 'Liste des propriétaires',
    'proprietaire/new.html.twig' => 'Ajouter un propriétaire',
    'proprietaire/show.html.twig' => 'Détails d\'un propriétaire',
    'proprietaire/edit.html.twig' => 'Modifier un propriétaire',
    'locataire/index.html.twig' => 'Liste des locataires',
    'locataire/new.html.twig' => 'Ajouter un locataire',
    'locataire/show.html.twig' => 'Détails d\'un locataire',
    'locataire/edit.html.twig' => 'Modifier un locataire',
    'contrat/index.html.twig' => 'Liste des contrats',
    'contrat/new.html.twig' => 'Ajouter un contrat',
    'contrat/show.html.twig' => 'Détails d\'un contrat',
    'contrat/edit.html.twig' => 'Modifier un contrat',
    'revenu/index.html.twig' => 'Liste des revenus',
    'revenu/new.html.twig' => 'Ajouter un revenu',
    'revenu/show.html.twig' => 'Détails d\'un revenu',
    'revenu/edit.html.twig' => 'Modifier un revenu',
    'depense/index.html.twig' => 'Liste des dépenses',
    'depense/new.html.twig' => 'Ajouter une dépense',
    'depense/show.html.twig' => 'Détails d\'une dépense',
    'depense/edit.html.twig' => 'Modifier une dépense',
    'document/index.html.twig' => 'Liste des documents',
    'document/new.html.twig' => 'Ajouter un document',
    'document/show.html.twig' => 'Détails d\'un document',
    'document/edit.html.twig' => 'Modifier un document',
];

$templatesDir = __DIR__ . '/../templates';
$missingTemplates = [];
$existingTemplates = [];

foreach ($requiredTemplates as $template => $description) {
    $templatePath = $templatesDir . '/' . $template;
    if (file_exists($templatePath)) {
        $existingTemplates[] = "✅ $template - $description";
    } else {
        $missingTemplates[] = "❌ $template - $description";
    }
}

echo "📋 Templates existants :\n";
foreach ($existingTemplates as $template) {
    echo "  $template\n";
}

if (!empty($missingTemplates)) {
    echo "\n❌ Templates manquants :\n";
    foreach ($missingTemplates as $template) {
        echo "  $template\n";
    }
    echo "\n⚠️  Ces templates doivent être créés pour éviter les erreurs.\n";
} else {
    echo "\n✨ Tous les templates requis existent !\n";
}

echo "\n📁 Répertoire des templates : $templatesDir\n";
echo "🔧 Pour créer les templates manquants, utilisez les commandes de création de fichiers.\n";
