-- ============================================
-- Script de création de la base de données
-- TP CRUD PHP/MySQL
-- ============================================

-- Création de la base de données si elle n'existe pas
-- CHARACTER SET utf8mb4 : support complet de l'Unicode (y compris les emojis)
-- COLLATE utf8mb4_unicode_ci : classement insensible à la casse
CREATE DATABASE IF NOT EXISTS tp_crud_php 
    CHARACTER SET utf8mb4 
    COLLATE utf8mb4_unicode_ci;

-- Sélectionner la base de données pour les opérations suivantes
USE tp_crud_php;

-- ============================================
-- Suppression de la table si elle existe
-- (pour permettre la réexécution du script)
-- ============================================
DROP TABLE IF EXISTS users;

-- ============================================
-- Création de la table users
-- ============================================
CREATE TABLE users (
    -- Identifiant unique auto-incrémenté
    -- PRIMARY KEY : clé primaire (index unique automatique)
    -- AUTO_INCREMENT : génère automatiquement un ID unique
    id INT AUTO_INCREMENT PRIMARY KEY,
    
    -- Adresse email de l'utilisateur
    -- VARCHAR(255) : chaîne de caractères variable (max 255 caractères)
    -- NOT NULL : champ obligatoire
    -- UNIQUE : chaque email doit être unique dans la table
    email VARCHAR(255) NOT NULL UNIQUE,
    
    -- Mot de passe haché
    -- VARCHAR(255) : suffisant pour stocker un hash bcrypt (60 caractères)
    -- NOT NULL : champ obligatoire
    password VARCHAR(255) NOT NULL,
    
    -- Rôle de l'utilisateur
    -- ENUM : type énuméré (seulement les valeurs listées sont acceptées)
    -- NOT NULL : champ obligatoire
    -- DEFAULT 'guest' : valeur par défaut si non spécifiée
    role ENUM('guest', 'admin', 'author', 'editor') NOT NULL DEFAULT 'guest',
    
    -- Date de création
    -- TIMESTAMP : type de données pour les dates/heures
    -- DEFAULT CURRENT_TIMESTAMP : valeur par défaut = date/heure actuelle
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    -- Date de dernière modification
    -- DEFAULT CURRENT_TIMESTAMP : valeur initiale = date/heure actuelle
    -- ON UPDATE CURRENT_TIMESTAMP : mise à jour automatique à chaque modification
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    -- Index sur l'email pour améliorer les performances des recherches
    -- Déjà créé par UNIQUE, mais on peut le spécifier explicitement
    INDEX idx_email (email)
    
) ENGINE=InnoDB 
  DEFAULT CHARSET=utf8mb4 
  COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Insertion de données de test
-- ============================================
-- Note : Les mots de passe sont des hashs bcrypt
-- Pour générer un nouveau hash, utiliser : password_hash('motdepasse', PASSWORD_DEFAULT)
-- Les hashs ci-dessous correspondent tous au mot de passe "password123"

INSERT INTO users (email, password, role) VALUES
-- Utilisateur administrateur
('admin@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),

-- Utilisateur auteur
('author@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'author'),

-- Utilisateur éditeur
('editor@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'editor'),

-- Utilisateur invité
('guest@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'guest');

-- ============================================
-- Vérification des données insérées
-- ============================================
-- Décommenter pour voir les données insérées
-- SELECT * FROM users;

