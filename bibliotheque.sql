-- ===========================================================
-- bibliotheque.sql
-- Script SQL pour créer la base de données et la table livres
-- À exécuter dans phpMyAdmin > Onglet SQL
-- ===========================================================

-- Étape 1 : Créer la base de données
CREATE DATABASE IF NOT EXISTS bibliotheque
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

-- Étape 2 : Sélectionner la base de données
USE bibliotheque;

-- Étape 3 : Créer la table livres
CREATE TABLE IF NOT EXISTS livres (
    id         INT          AUTO_INCREMENT PRIMARY KEY,  -- Identifiant unique
    titre      VARCHAR(200) NOT NULL,                    -- Titre du livre
    auteur     VARCHAR(150) NOT NULL,                    -- Auteur
    annee      YEAR         NOT NULL,                    -- Année de publication
    genre      VARCHAR(100) NOT NULL,                    -- Genre littéraire
    quantite   INT          NOT NULL DEFAULT 1,          -- Nb d'exemplaires
    created_at TIMESTAMP    DEFAULT CURRENT_TIMESTAMP    -- Date d'ajout
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Étape 4 : Insérer des données de test
INSERT INTO livres (titre, auteur, annee, genre, quantite) VALUES
    ('Le Petit Prince',             'Antoine de Saint-Exupéry', 1943, 'Conte',          3),
    ('1984',                        'George Orwell',             1949, 'Dystopie',       2),
    ("L'Alchimiste",                'Paulo Coelho',              1988, 'Roman',          5),
    ('Les Misérables',              'Victor Hugo',               1862, 'Roman historique',1),
    ('Le Comte de Monte-Cristo',    'Alexandre Dumas',           1844, 'Aventure',       2),
    ('Harry Potter et la Pierre Philosophale', 'J.K. Rowling',  1997, 'Fantasy',        4),
    ('Dune',                        'Frank Herbert',             1965, 'Science-Fiction', 3);

-- Vérification : afficher les données insérées
SELECT * FROM livres;
