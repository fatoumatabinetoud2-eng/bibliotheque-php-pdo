-- Création de la base de données
CREATE DATABASE IF NOT EXISTS bibliotheque CHARACTER SET utf8 COLLATE utf8_general_ci;
USE bibliotheque;

CREATE TABLE IF NOT EXISTS auteurs (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    nom         VARCHAR(100) NOT NULL,
    prenom      VARCHAR(100) NOT NULL,
    nationalite VARCHAR(100)
);

CREATE TABLE IF NOT EXISTS categories (
    id      INT AUTO_INCREMENT PRIMARY KEY,
    libelle VARCHAR(100) NOT NULL
);

CREATE TABLE IF NOT EXISTS livres (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    titre        VARCHAR(150) NOT NULL,
    isbn         VARCHAR(50),
    annee        INT,
    quantite     INT DEFAULT 1,
    auteur_id    INT,
    categorie_id INT,
    FOREIGN KEY (auteur_id)    REFERENCES auteurs(id)    ON DELETE SET NULL,
    FOREIGN KEY (categorie_id) REFERENCES categories(id) ON DELETE SET NULL
);

-- Données de test
INSERT INTO auteurs (nom, prenom, nationalite) VALUES
    ('Hugo',    'Victor',   'Française'),
    ('Camus',   'Albert',   'Française'),
    ('Tolstoï', 'Léon',     'Russe');

INSERT INTO categories (libelle) VALUES
    ('Roman'),
    ('Philosophie'),
    ('Poésie'),
    ('Science-Fiction');

INSERT INTO livres (titre, isbn, annee, quantite, auteur_id, categorie_id) VALUES
    ('Les Misérables',      '978-2-07-040850-4', 1862, 3, 1, 1),
    ('Notre-Dame de Paris', '978-2-07-036024-5', 1831, 2, 1, 1),
    ('L\'Étranger',         '978-2-07-036024-6', 1942, 4, 2, 1),
    ('Le Mythe de Sisyphe', '978-2-07-032234-3', 1942, 2, 2, 2),
    ('Guerre et Paix',      '978-2-07-040123-1', 1869, 1, 3, 1);
