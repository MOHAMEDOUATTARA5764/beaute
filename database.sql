-- ============================================
-- Script SQL - Guide Touristique Burkina Faso
-- IT2 LIT2 - ISIG 2024-2025
-- ============================================

CREATE DATABASE IF NOT EXISTS burkina_tourisme;
USE burkina_tourisme;

CREATE TABLE IF NOT EXISTS commande (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom_client VARCHAR(100) NOT NULL,
    produit VARCHAR(100) NOT NULL,
    quantite INT NOT NULL,
    prix_unitaire FLOAT NOT NULL,
    montant FLOAT NOT NULL
);

-- Données de test
INSERT INTO reservation (nom_client, produit, quantite, prix_unitaire, montant) VALUES
('Ouédraogo Idrissa',   'Circuit Ouagadougou 3 jours',   2, 45000, 90000),
('Traoré Aminata',      'Visite Ruines de Loropéni',      1, 25000, 25000),
('Sawadogo Paul',       'Safari Ranch de Nazinga',        3, 60000, 180000),
('Compaoré Fatoumata',  'Festival FESPACO Pass complet',  2, 35000, 70000);
