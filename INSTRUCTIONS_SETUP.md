# Instructions de configuration du système de gestion de patrimoine

## Étapes d'installation et de configuration

### 1. Configuration de la base de données

Assurez-vous que MySQL est installé et en cours d'exécution. Créez la base de données :

```sql
CREATE DATABASE gestion_patrimoine CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 2. Installation des dépendances

```bash
# Installer les dépendances PHP
composer install

# Installer les dépendances frontend
npm install
```

### 3. Configuration de l'environnement

Vérifiez que le fichier `.env.local` est correctement configuré :

```env
DATABASE_URL="mysql://root:@127.0.0.1:3306/gestion_patrimoine?serverVersion=8.0&charset=utf8mb4"
```

### 4. Migration de la base de données

```bash
# Exécuter les migrations pour créer les tables
php bin/console doctrine:migrations:migrate
```

### 5. Chargement des données de test

```bash
# Option 1: Installation propre (recommandé) - nettoie et recrée tout
php scripts/setup_clean.php

# Option 2: Installation complète (si tables vides)
php scripts/setup_complete.php

# Option 3: En deux étapes
# 1. Créer les utilisateurs avec mots de passe hashés
php scripts/create_users.php
# 2. Charger les autres données de test
mysql -u root -p gestion_patrimoine < fixtures/test_data.sql
```

### 6. Compilation des assets frontend

```bash
# Compiler les assets CSS et JavaScript
npm run build
```

### 7. Démarrage de l'application

```bash
# Démarrer le serveur Symfony
php bin/console server:run

# Dans un autre terminal, démarrer le watcher pour le développement
npm run dev
```

## Accès à l'application

- **URL principale**: http://localhost:8000
- **Interface d'administration**: http://localhost:8000/admin

## Comptes de test

### Utilisateurs disponibles :

1. **Administrateur**
   - Email: `admin@patrimoine.com`
   - Mot de passe: `password`
   - Rôle: Administrateur

2. **Propriétaire**
   - Email: `proprietaire1@patrimoine.com`
   - Mot de passe: `password`
   - Rôle: Propriétaire

3. **Locataire**
   - Email: `locataire1@patrimoine.com`
   - Mot de passe: `password`
   - Rôle: Locataire

## Données de test incluses

### Propriétaires (3)
- Jean Dupont (2 biens)
- Marie Durand (1 bien)
- Pierre Bernard (2 biens)

### Locataires (3)
- Sophie Martin (appartement T3 Paris)
- Thomas Petit (studio Lyon)
- Camille Leroy (appartement T4 Marseille)

### Biens immobiliers (5)
- Appartement T3 Paris Centre (loué)
- Studio Lyon Confluence (loué)
- Maison Famille Banlieue (disponible)
- Appartement T4 Marseille Vieux-Port (loué)
- Loft Bordeaux Chartrons (disponible)

### Contrats de location (3)
- Contrat ACT-2024-001: T3 Paris → Sophie Martin
- Contrat ACT-2024-002: Studio Lyon → Thomas Petit
- Contrat ACT-2024-003: T4 Marseille → Camille Leroy

### Transactions financières
- **Dépenses**: 5 enregistrements (réparations, assurances, taxes, etc.)
- **Revenus**: 5 enregistrements (loyers, charges, etc.)

### Documents (7)
- Contrats de location
- Cartes d'identité
- Justificatifs de domicile
- États des lieux
- Diagnostics techniques
- Attestations d'assurance
- Titres de propriété

## Fonctionnalités disponibles

### Modules principaux
1. **Gestion des biens** - Ajout, modification, consultation des propriétés
2. **Gestion des propriétaires** - Informations et suivi des propriétaires
3. **Gestion des locataires** - Dossiers locataires et garanties
4. **Contrats et baux** - Création et suivi des contrats de location
5. **Gestion financière** - Revenus, dépenses, rapports
6. **Gestion documentaire** - Stockage et organisation des documents

### Tableau de bord
- Vue d'ensemble du patrimoine
- Graphiques et statistiques
- Alertes et échéances
- Rapports financiers

### API REST
- 50+ endpoints pour toutes les fonctionnalités
- Documentation automatique via API Platform
- Authentification JWT

## Dépannage

### Problèmes courants

1. **Erreur de connexion à la base de données**
   - Vérifiez que MySQL est en cours d'exécution
   - Vérifiez les identifiants dans `.env.local`
   - Assurez-vous que la base de données existe

2. **Erreur de migration**
   - Supprimez toutes les tables et recommencez
   - Vérifiez les permissions de l'utilisateur MySQL

3. **Assets non compilés**
   - Exécutez `npm install` puis `npm run build`
   - Vérifiez que Node.js est installé

4. **Permissions de fichiers**
   - Assurez-vous que les répertoires `var/` et `public/uploads/` sont accessibles en écriture

### Commandes utiles

```bash
# Vider le cache
php bin/console cache:clear

# Vérifier la configuration
php bin/console debug:config

# Voir les routes
php bin/console debug:router

# Vérifier les entités
php bin/console doctrine:mapping:info

# Valider le schéma
php bin/console doctrine:schema:validate
```

## Support

Pour toute question ou problème, consultez :
- La documentation Symfony : https://symfony.com/doc
- La documentation Doctrine : https://www.doctrine-project.org/projects/orm.html
- Les logs dans `var/log/dev.log` pour le débogage
