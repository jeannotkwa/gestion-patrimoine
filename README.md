# Application de Gestion de Patrimoine

Une application web complète pour la gestion et le suivi complet des actifs d'un patrimoine (principalement immobilier et mobilier), développée avec Symfony et MySQL.

## 🏗️ Architecture

L'application est structurée en six modules principaux :

### 1. 🏠 Gestion des Actifs
- **Entité** : `Bien`
- **Fonctionnalités** : Gestion des biens immobiliers et mobiliers
- **Attributs** : Titre, description, adresse, surface, valeur, statut de disponibilité, etc.

### 2. 👥 Gestion des Entités
- **Entités** : `Personne`, `Proprietaire`, `Locataire`
- **Fonctionnalités** : Gestion des propriétaires et locataires
- **Attributs** : Informations personnelles, coordonnées, situation professionnelle, etc.

### 3. 📋 Contrats et Baux
- **Entité** : `Contrat`
- **Fonctionnalités** : Gestion des contrats de location, vente, gestion
- **Attributs** : Référence, dates, montants, conditions, statut, etc.

### 4. 💰 Gestion Financière
- **Entités** : `Depense`, `Revenu`
- **Fonctionnalités** : Suivi des dépenses et revenus
- **Attributs** : Montants, catégories, dates, statuts de paiement, etc.

### 5. 📊 Rapports et Tableau de Bord
- **Contrôleur** : `DashboardController`
- **Fonctionnalités** : Statistiques, performances, alertes
- **Métriques** : Valeur du patrimoine, rendement, bénéfices, etc.

### 6. 📁 Gestion Documentaire
- **Entité** : `Document`
- **Fonctionnalités** : Stockage et organisation des documents
- **Attributs** : Fichiers, types, dates d'expiration, tags, etc.

## 🚀 Installation

### Prérequis
- PHP 8.1+
- MySQL 8.0+
- Composer
- Symfony CLI

### Configuration

1. **Cloner le projet**
```bash
git clone <repository-url>
cd gestion-patrimoine
```

2. **Installer les dépendances**
```bash
composer install
```

3. **Configurer la base de données**
```bash
# Modifier le fichier .env
DATABASE_URL="mysql://app:!ChangeMe!@127.0.0.1:3306/gestion_patrimoine?serverVersion=8.0.32&charset=utf8mb4"
```

4. **Créer la base de données**
```bash
php bin/console doctrine:database:create
```

5. **Exécuter les migrations**
```bash
php bin/console doctrine:migrations:migrate
```

6. **Démarrer le serveur**
```bash
php bin/console server:run
```

## 📡 API RESTful

L'application expose des endpoints RESTful pour tous les modules :

### Authentification
- `POST /api/auth/register` - Inscription
- `POST /api/auth/login` - Connexion
- `GET /api/auth/profile` - Profil utilisateur
- `PUT /api/auth/profile` - Mettre à jour le profil
- `POST /api/auth/change-password` - Changer le mot de passe
- `POST /api/auth/logout` - Déconnexion

### Biens
- `GET /api/biens` - Lister les biens
- `POST /api/biens` - Créer un bien
- `GET /api/biens/{id}` - Détails d'un bien
- `PUT /api/biens/{id}` - Mettre à jour un bien
- `DELETE /api/biens/{id}` - Supprimer un bien
- `GET /api/biens/stats` - Statistiques des biens
- `PATCH /api/biens/{id}/disponibilite` - Mettre à jour la disponibilité

### Propriétaires
- `GET /api/proprietaires` - Lister les propriétaires
- `POST /api/proprietaires` - Créer un propriétaire
- `GET /api/proprietaires/{id}` - Détails d'un propriétaire
- `PUT /api/proprietaires/{id}` - Mettre à jour un propriétaire
- `DELETE /api/proprietaires/{id}` - Supprimer un propriétaire
- `GET /api/proprietaires/stats` - Statistiques des propriétaires

### Locataires
- `GET /api/locataires` - Lister les locataires
- `POST /api/locataires` - Créer un locataire
- `GET /api/locataires/{id}` - Détails d'un locataire
- `PUT /api/locataires/{id}` - Mettre à jour un locataire
- `DELETE /api/locataires/{id}` - Supprimer un locataire
- `GET /api/locataires/stats` - Statistiques des locataires

### Contrats
- `GET /api/contrats` - Lister les contrats
- `POST /api/contrats` - Créer un contrat
- `GET /api/contrats/{id}` - Détails d'un contrat
- `PUT /api/contrats/{id}` - Mettre à jour un contrat
- `DELETE /api/contrats/{id}` - Supprimer un contrat
- `GET /api/contrats/actifs` - Contrats actifs
- `GET /api/contrats/expirant` - Contrats expirant bientôt
- `GET /api/contrats/stats` - Statistiques des contrats
- `PATCH /api/contrats/{id}/resilier` - Résilier un contrat

### Dépenses
- `GET /api/depenses` - Lister les dépenses
- `POST /api/depenses` - Créer une dépense
- `GET /api/depenses/{id}` - Détails d'une dépense
- `PUT /api/depenses/{id}` - Mettre à jour une dépense
- `DELETE /api/depenses/{id}` - Supprimer une dépense
- `GET /api/depenses/non-payees` - Dépenses non payées
- `GET /api/depenses/stats` - Statistiques des dépenses
- `PATCH /api/depenses/{id}/payer` - Marquer comme payée

### Revenus
- `GET /api/revenus` - Lister les revenus
- `POST /api/revenus` - Créer un revenu
- `GET /api/revenus/{id}` - Détails d'un revenu
- `PUT /api/revenus/{id}` - Mettre à jour un revenu
- `DELETE /api/revenus/{id}` - Supprimer un revenu
- `GET /api/revenus/non-encaisses` - Revenus non encaissés
- `GET /api/revenus/stats` - Statistiques des revenus
- `PATCH /api/revenus/{id}/encaisser` - Marquer comme encaissé

### Documents
- `GET /api/documents` - Lister les documents
- `POST /api/documents` - Créer un document
- `GET /api/documents/{id}` - Détails d'un document
- `PUT /api/documents/{id}` - Mettre à jour un document
- `DELETE /api/documents/{id}` - Supprimer un document
- `GET /api/documents/expirants` - Documents expirant bientôt
- `GET /api/documents/expires` - Documents expirés
- `GET /api/documents/stats` - Statistiques des documents
- `GET /api/documents/{id}/telecharger` - Télécharger un document

### Tableau de Bord
- `GET /api/dashboard` - Tableau de bord général
- `GET /api/dashboard/performance` - Performance du patrimoine
- `GET /api/dashboard/rapports` - Rapports disponibles

## 🔒 Sécurité

- **Authentification JWT** (à configurer avec lexik/jwt-authentication-bundle)
- **Rôles** : ROLE_USER, ROLE_ADMIN
- **Validation** des données avec Symfony Validator
- **Protection CSRF** activée

## 📊 Fonctionnalités Clés

### Gestion Complète
- Suivi des biens immobiliers et mobiliers
- Gestion des propriétaires et locataires
- Contrats de location et baux
- Suivi financier détaillé

### Tableau de Bord
- Vue d'ensemble du patrimoine
- Statistiques en temps réel
- Alertes et notifications
- Rapports de performance

### API RESTful
- Endpoints complets pour tous les modules
- Pagination et filtrage
- Sérialisation avec groupes
- Documentation automatique

### Sécurité
- Authentification sécurisée
- Gestion des rôles
- Validation des entrées
- Protection des données

## 🛠️ Technologies Utilisées

- **Backend** : Symfony 6.x
- **Base de données** : MySQL 8.0
- **ORM** : Doctrine
- **API** : API Platform
- **Sécurité** : Symfony Security
- **Validation** : Symfony Validator
- **Sérialisation** : Symfony Serializer

## 📝 Développement

### Structure des fichiers
```
src/
├── Controller/          # Contrôleurs API
├── Entity/             # Entités Doctrine
├── Repository/         # Repositories personnalisés
├── ApiResource/        # Ressources API Platform
└── Kernel.php

config/
├── packages/          # Configuration des bundles
├── routes.yaml        # Configuration des routes
└── services.yaml      # Configuration des services

migrations/           # Migrations de base de données
templates/            # Templates Twig
public/              # Fichiers publics
```

### Commandes utiles
```bash
# Créer une entité
php bin/console make:entity

# Créer un contrôleur
php bin/console make:controller

# Créer une migration
php bin/console make:migration

# Exécuter les migrations
php bin/console doctrine:migrations:migrate

# Vider le cache
php bin/console cache:clear

# Lancer les tests
php bin/console phpunit
```

## 🚀 Déploiement

### Production
1. Configurer les variables d'environnement
2. Exécuter les migrations
3. Vider le cache en mode production
4. Configurer le serveur web (Apache/Nginx)

### Docker
```dockerfile
# Dockerfile à créer pour le déploiement conteneurisé
```

## 📈 Évolutions Possibles

- **Frontend** : Application React/Vue.js
- **Notifications** : Emails, SMS, push
- **Exports** : PDF, Excel, CSV
- **Multilingue** : Internationalisation
- **Mobile** : Application iOS/Android
- **Analytics** : Tableaux de bord avancés

## 📞 Support

Pour toute question ou problème, veuillez contacter l'équipe de développement.

---

**Note** : Cette application est un projet de démonstration. Pour une utilisation en production, veuillez effectuer les tests de sécurité nécessaires et configurer correctement l'environnement.
#   g e s t i o n - p a t r i m o i n e  
 