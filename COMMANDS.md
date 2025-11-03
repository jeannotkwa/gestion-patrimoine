# Commandes d'Installation et d'Utilisation

## 🚀 Installation Initiale

### 1. Cloner le projet
```bash
git clone <repository-url>
cd gestion-patrimoine
```

### 2. Installer les dépendances
```bash
composer install
```

### 3. Configurer l'environnement
```bash
# Copier le fichier d'environnement
cp .env .env.local

# Éditer .env.local avec vos configurations
# DATABASE_URL="mysql://user:password@127.0.0.1:3306/gestion_patrimoine?serverVersion=8.0.32&charset=utf8mb4"
# APP_SECRET=votre-cle-secrete
# APP_URL=http://localhost:8000
```

### 4. Créer la base de données
```bash
php bin/console doctrine:database:create
```

### 5. Exécuter les migrations
```bash
php bin/console doctrine:migrations:migrate
```

### 6. Charger les données de test (optionnel)
```bash
php bin/console doctrine:fixtures:load
```

## 🔧 Développement

### Démarrer le serveur de développement
```bash
php bin/console server:run
```

### Vider le cache
```bash
# Vider le cache de développement
php bin/console cache:clear

# Vider le cache de production
php bin/console cache:clear --env=prod

# Vider le cache pour un environnement spécifique
php bin/console cache:clear --env=dev
```

### Générer les assets
```bash
# En développement
npm run dev

# En production
npm run build
```

## 📊 Gestion des Entités

### Créer une nouvelle entité
```bash
php bin/console make:entity
```

### Créer un repository
```bash
php bin/console make:repository
```

### Créer un formulaire
```bash
php bin/console make:form
```

### Créer un contrôleur
```bash
php bin/console make:controller
```

### Créer un CRUD complet
```bash
php bin/console make:crud
```

## 🗄️ Gestion de la Base de Données

### Créer une migration
```bash
php bin/console make:migration
```

### Exécuter les migrations
```bash
# Exécuter toutes les migrations
php bin/console doctrine:migrations:migrate

# Exécuter une migration spécifique
php bin/console doctrine:migrations:migrate --version=20240101000000

# Exécuter jusqu'à une version
php bin/console doctrine:migrations:migrate --to=20240101000000
```

### Annuler une migration
```bash
php bin/console doctrine:migrations:migrate --version=20240101000000 --down
```

### Voir le statut des migrations
```bash
php bin/console doctrine:migrations:status
```

### Valider le schéma
```bash
php bin/console doctrine:schema:validate
```

### Créer le schéma SQL
```bash
php bin/console doctrine:schema:create --dump-sql
```

## 🔍 Debug et Tests

### Voir les routes
```bash
# Toutes les routes
php bin/console debug:router

# Route spécifique
php bin/console debug:router app_dashboard

# Routes avec correspondance
php bin/console debug:router --show-aliases
```

### Voir la configuration
```bash
# Toute la configuration
php bin/console debug:config

# Configuration spécifique
php bin/console debug:config framework
```

### Voir les services
```bash
# Tous les services
php bin/console debug:container

# Service spécifique
php bin/console debug:container app.service.dashboard
```

### Exécuter les tests
```bash
# Tous les tests
php bin/phpunit

# Tests spécifiques
php bin/phpunit tests/Unit/Entity/BienTest.php

# Tests avec couverture
php bin/phpunit --coverage-html coverage
```

## 📡 API

### Tester les endpoints API
```bash
# Lister les biens
curl -X GET "http://localhost:8000/api/biens" -H "Content-Type: application/json"

# Créer un bien
curl -X POST "http://localhost:8000/api/biens" \
  -H "Content-Type: application/json" \
  -d '{"titre":"Mon Bien","adresse":"123 rue de la Paix","codePostal":"75001","ville":"Paris"}'

# Mettre à jour un bien
curl -X PUT "http://localhost:8000/api/biens/1" \
  -H "Content-Type: application/json" \
  -d '{"titre":"Mon Bien Modifié"}'

# Supprimer un bien
curl -X DELETE "http://localhost:8000/api/biens/1"
```

### Authentification API
```bash
# S'inscrire
curl -X POST "http://localhost:8000/api/auth/register" \
  -H "Content-Type: application/json" \
  -d '{"email":"test@example.com","password":"password123","nom":"Doe","prenom":"John"}'

# Se connecter
curl -X POST "http://localhost:8000/api/auth/login" \
  -H "Content-Type: application/json" \
  -d '{"email":"test@example.com","password":"password123"}'
```

## 📊 Gestion des Assets

### Installer les dépendances frontend
```bash
npm install
```

### Compiler les assets
```bash
# Développement (avec watch)
npm run dev

# Production
npm run build

# Développement avec surveillance
npm run watch
```

### Optimiser les assets
```bash
# Optimiser pour la production
php bin/console asset_mapper:compile

# Vider les anciens assets
php bin/console asset_mapper:clear
```

## 🔒 Sécurité

### Générer une clé secrète
```bash
php -r "echo 'APP_SECRET=' . bin2hex(random_bytes(32)) . PHP_EOL;"
```

### Hacher un mot de passe
```bash
php bin/console security:hash-password
```

### Vérifier la sécurité
```bash
# Vérifier la configuration de sécurité
php bin/console debug:config security

# Vérifier les firewalls
php bin/console debug:firewall
```

## 📝 Maintenance

### Vider les logs
```bash
# Vider tous les logs
rm -rf var/log/*

# Vider les logs de production
rm -rf var/log/prod.log
```

### Nettoyer le projet
```bash
# Nettoyer complètement
rm -rf var/cache/* var/log/*

# Nettoyer pour un environnement spécifique
php bin/console cache:clear --env=prod
rm -rf var/log/prod.log
```

### Mettre à jour les dépendances
```bash
# Mettre à jour Composer
composer update

# Mettre à jour npm
npm update

# Mettre à jour les dépendances de sécurité
composer update --no-dev --prefer-stable
```

## 🚀 Déploiement

### Préparer pour la production
```bash
# Installer les dépendances de production
composer install --no-dev --optimize-autoloader

# Vider le cache de production
php bin/console cache:clear --env=prod

# Optimiser le composer autoloader
composer dump-autoload --optimize

# Créer le cache de production
php bin/console cache:warmup --env=prod
```

### Déployer avec Docker
```bash
# Construire l'image
docker build -t gestion-patrimoine .

# Lancer le conteneur
docker run -p 8000:8000 gestion-patrimoine

# Avec docker-compose
docker-compose up -d
```

## 🔍 Dépannage

### Vérifier la configuration PHP
```bash
php -v
php -m | grep -E "(pdo|mysql|curl|json)"
php --ini | grep -E "(memory_limit|max_execution_time|upload_max_filesize)"
```

### Vérifier les extensions requises
```bash
php -m | grep -E "(pdo|mysql|curl|json|mbstring|tokenizer|xml)"
```

### Vérifier les permissions
```bash
# Permissions pour var/
chmod -R 755 var/
chmod -R 777 var/cache/
chmod -R 777 var/log/

# Permissions pour assets/
chmod -R 755 public/
```

### Activer le mode debug
```bash
# Dans .env
APP_ENV=dev
APP_DEBUG=true
```

## 📊 Monitoring

### Vérifier la santé de l'application
```bash
php bin/console about
```

### Analyser les performances
```bash
# Profiler de requêtes
php bin/console doctrine:query:dql "SELECT b FROM App\Entity\Bien b" --show-sql

# Analyser les performances
php bin/console debug:container --tag=doctrine
```

## 🎯 Commandes Personnalisées

### Nettoyer les données de test
```bash
php bin/console doctrine:query:sql "TRUNCATE TABLE bien; TRUNCATE TABLE proprietaire; TRUNCATE TABLE locataire;"
```

### Générer des données de test
```bash
php bin/console doctrine:fixtures:load --group=test
```

### Exporter les données
```bash
# Exporter en CSV
php bin/console app:export:biens csv

# Exporter en PDF
php bin/console app:export:biens pdf
```

---

## 📋 Checklist de Déploiement

- [ ] Configurer la base de données
- [ ] Exécuter les migrations
- [ ] Configurer les variables d'environnement
- [ ] Installer les dépendances de production
- [ ] Compiler les assets
- [ ] Vider le cache
- [ ] Configurer le serveur web
- [ ] Tester l'application
- [ ] Configurer HTTPS
- [ ] Mettre en place les backups

## 🚨 Erreurs Communes

### Erreur de connexion à la base de données
```bash
# Vérifier les identifiants
php bin/console doctrine:database:create

# Vérifier que MySQL fonctionne
mysql -u user -p -h localhost
```

### Erreur de permissions
```bash
# Corriger les permissions du dossier var
sudo chown -R www-data:www-data var/
sudo chmod -R 755 var/
```

### Erreur de cache
```bash
# Vider complètement le cache
rm -rf var/cache/*
php bin/console cache:clear
```

---

**Note importante** : Remplacez `your-secret-key-here` et les identifiants de base de données par vos propres valeurs sécurisées !
