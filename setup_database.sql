-- Script de création de la base de données pour la gestion de patrimoine
-- Exécuter ce script dans MySQL avant de lancer les migrations

-- Créer la base de données si elle n'existe pas
CREATE DATABASE IF NOT EXISTS `gestion_patrimoine`
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

-- Utiliser la base de données
USE `gestion_patrimoine`;

-- Créer les tables de base qui existent déjà
CREATE TABLE IF NOT EXISTS `category` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `libelle` VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `type_de_bien` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `libelle` VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insérer des données de base
INSERT IGNORE INTO `category` (`libelle`) VALUES
('Résidentiel'), ('Commercial'), ('Terrain'), ('Parking'), ('Autre');

INSERT IGNORE INTO `type_de_bien` (`libelle`) VALUES
('Appartement'), ('Maison'), ('Studio'), ('Villa'), ('Local commercial'), ('Garage'), ('Autre');
