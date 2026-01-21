-- Créer les tables manuellement avant d'importer les données
USE gestionstock;

-- Table achats
CREATE TABLE IF NOT EXISTS achats (
    id INT PRIMARY KEY AUTO_INCREMENT,
    utilisateur_id INT,
    date_achat DATETIME,
    montant_total DECIMAL(10,2)
);

-- Table achats_produits  
CREATE TABLE IF NOT EXISTS achats_produits (
    id INT PRIMARY KEY AUTO_INCREMENT,
    achat_id INT,
    produit_id INT,
    quantite INT,
    prix_unitaire DECIMAL(10,2)
);

-- Table approvisionnements
CREATE TABLE IF NOT EXISTS approvisionnements (
    id INT PRIMARY KEY AUTO_INCREMENT,
    date_approvisionnement DATETIME,
    utilisateur_id INT,
    description TEXT
);

-- Table approvisionnements_produits
CREATE TABLE IF NOT EXISTS approvisionnements_produits (
    id INT PRIMARY KEY AUTO_INCREMENT,
    approvisionnement_id INT,
    produit_id INT,
    quantite INT
);

-- Table categories
CREATE TABLE IF NOT EXISTS categories (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(255),
    description TEXT
);

-- Table entrees_stock
CREATE TABLE IF NOT EXISTS entrees_stock (
    id INT PRIMARY KEY AUTO_INCREMENT,
    produit_id INT,
    quantite INT,
    date_entree DATETIME
);

-- Table photos
CREATE TABLE IF NOT EXISTS photos (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom_fichier VARCHAR(255),
    produit_id INT
);

-- Table produits
CREATE TABLE IF NOT EXISTS produits (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(255),
    description TEXT,
    prix DECIMAL(10,2),
    categorie_id INT
);

-- Table sorties_stock
CREATE TABLE IF NOT EXISTS sorties_stock (
    id INT PRIMARY KEY AUTO_INCREMENT,
    produit_id INT,
    quantite INT,
    date_sortie DATETIME,
    utilisateur_id INT
);

-- Table stock
CREATE TABLE IF NOT EXISTS stock (
    id INT PRIMARY KEY AUTO_INCREMENT,
    produit_id INT,
    quantite INT,
    date_maj DATETIME
);

-- Table utilisateurs
CREATE TABLE IF NOT EXISTS utilisateurs (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(255),
    email VARCHAR(255),
    mot_de_passe VARCHAR(255),
    role VARCHAR(50)
);