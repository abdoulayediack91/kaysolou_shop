-- Création de la base et des tables avec noms français
-- Base : kaysolou_shop
-- Encodage : utf8mb4

CREATE DATABASE IF NOT EXISTS `kaysolou_shop` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `kaysolou_shop`;

-- Table des produits
CREATE TABLE IF NOT EXISTS `produits` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `reference` VARCHAR(64) DEFAULT NULL,
  `nom` VARCHAR(255) NOT NULL,
  `description` TEXT DEFAULT NULL,
  `prix` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `stock` INT DEFAULT NULL,
  `cree_le` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table des commandes
CREATE TABLE IF NOT EXISTS `commandes` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `client_nom` VARCHAR(255) DEFAULT NULL,
  `email` VARCHAR(255) DEFAULT NULL,
  `adresse` TEXT DEFAULT NULL,
  `total` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `statut` VARCHAR(50) NOT NULL DEFAULT 'en_attente',
  `cree_le` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Lignes de commande (items)
CREATE TABLE IF NOT EXISTS `commande_items` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `commande_id` INT UNSIGNED NOT NULL,
  `produit_id` INT UNSIGNED DEFAULT NULL,
  `nom_produit` VARCHAR(255) NOT NULL,
  `quantite` INT NOT NULL DEFAULT 1,
  `prix_unitaire` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  FOREIGN KEY (`commande_id`) REFERENCES `commandes`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`produit_id`) REFERENCES `produits`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table newsletter (abonnés)
CREATE TABLE IF NOT EXISTS `newsletter` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `email` VARCHAR(255) NOT NULL,
  `nom` VARCHAR(255) DEFAULT NULL,
  `inscrit_le` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY `uq_news_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Indexes utiles
CREATE INDEX IF NOT EXISTS `idx_commandes_email` ON `commandes` (`email`(191));
CREATE INDEX IF NOT EXISTS `idx_produits_ref` ON `produits` (`reference`(64));

-- Fin
