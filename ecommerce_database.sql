-- Base de données e-commerce
CREATE DATABASE ecommerce_db;
USE ecommerce_db;

-- Table des catégories
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table des produits
CREATE TABLE produits (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(200) NOT NULL,
    description TEXT,
    prix DECIMAL(10,2) NOT NULL,
    image VARCHAR(255),
    images_supplementaires TEXT, -- JSON pour stocker plusieurs images
    stock INT DEFAULT 0,
    categorie_id INT,
    actif BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (categorie_id) REFERENCES categories(id) ON DELETE SET NULL
);

-- Table des utilisateurs (optionnelle)
CREATE TABLE utilisateurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    mot_de_passe VARCHAR(255) NOT NULL,
    adresse TEXT,
    telephone VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table des commandes
CREATE TABLE commandes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom_client VARCHAR(100) NOT NULL,
    email_client VARCHAR(150) NOT NULL,
    adresse_client TEXT NOT NULL,
    telephone_client VARCHAR(20),
    total DECIMAL(10,2) NOT NULL,
    statut ENUM('en_attente', 'confirmee', 'expediee', 'livree') DEFAULT 'en_attente',
    details_paiement TEXT, -- JSON pour stocker les détails simulés
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table des détails de commande
CREATE TABLE commande_details (
    id INT AUTO_INCREMENT PRIMARY KEY,
    commande_id INT NOT NULL,
    produit_id INT NOT NULL,
    quantite INT NOT NULL,
    prix_unitaire DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (commande_id) REFERENCES commandes(id) ON DELETE CASCADE,
    FOREIGN KEY (produit_id) REFERENCES produits(id) ON DELETE CASCADE
);

-- Insertion de données de test pour boutique féminine
INSERT INTO categories (nom, description) VALUES 
('Mode & Vêtements', '💕 Vêtements tendance et féminins'),
('Beauté & Cosmétiques', '✨ Produits de beauté et maquillage'),
('Accessoires', '👜 Sacs, bijoux et accessoires '),
('Lifestyle & Déco', '🌸 Articles pour un intérieur cosy et cute');

INSERT INTO produits (nom, description, prix, image, stock, categorie_id) VALUES 
('Robe Fleurie Rose', 'Adorable robe d\'été avec motifs floraux roses et blancs. Parfaite pour les journées ensoleillées ! 🌸', 45.99, 'robe_fleurie.jpg', 30, 1),
('Top Crop Pastel', 'Top court dans des tons pastel doux avec dentelle délicate. Super cute ! 💕', 25.99, 'top_pastel.jpg', 50, 1),
('Jupe Plissée Kawaii', 'Jupe plissée style kawaii disponible en rose bonbon et lilas 🎀', 35.99, 'jupe_kawaii.jpg', 40, 1),
('Palette Maquillage Sunset', 'Palette de fards à paupières aux couleurs chaudes et romantiques ✨', 32.99, 'palette_sunset.jpg', 25, 2),
('Gloss Pailleté', 'Gloss transparent avec paillettes dorées pour des lèvres brillantes 💋', 12.99, 'gloss_paillette.jpg', 60, 2),
('Masque Hydratant Licorne', 'Masque visage hydratant à l\'extrait de rose, packaging licorne 🦄', 8.99, 'masque_licorne.jpg', 80, 2),
('Sac à Main Mini Rose', 'Petit sac à main en cuir rose avec chaîne dorée. Trop mignon ! 👜', 65.99, 'sac_mini_rose.jpg', 20, 3),
('Boucles d\'Oreilles Étoiles', 'Délicates boucles d\'oreilles étoiles en plaqué or rose ⭐', 18.99, 'boucles_etoiles.jpg', 45, 3),
('Collier Cœur Cristal', 'Collier avec pendentif cœur en cristal rose, très élégant 💖', 28.99, 'collier_coeur.jpg', 35, 3),
('Lampe Lune LED', 'Lampe d\'ambiance en forme de lune avec changement de couleurs 🌙', 39.99, 'lampe_lune.jpg', 30, 4),
('Coussin Licorne Peluche', 'Coussin décoratif licorne tout doux en forme de nuage ☁️🦄', 22.99, 'coussin_licorne.jpg', 50, 4),
('Plaid Cosy Rose', 'Plaid ultra doux en fausse fourrure rose poudré 🌸', 45.99, 'plaid_rose.jpg', 25, 4);