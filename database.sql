-- Base de données pour Taxi DUE
-- Laravel 11 - Architecture MVC

-- Créer la base de données
CREATE DATABASE IF NOT EXISTS taxidue CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE taxidue;

-- Table des réservations
CREATE TABLE IF NOT EXISTS reservations (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL COMMENT 'Nom du client',
    phone VARCHAR(20) NOT NULL COMMENT 'Téléphone du client',
    pickup VARCHAR(255) NOT NULL COMMENT 'Adresse de départ',
    destination VARCHAR(255) NOT NULL COMMENT 'Adresse de destination',
    datetime DATETIME NOT NULL COMMENT 'Date et heure de la réservation',
    message TEXT NULL COMMENT 'Message optionnel du client',
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Date de création',
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Date de modification',
    INDEX idx_datetime (datetime),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Table des réservations de taxi';

-- Insérer des données de test (optionnel)
INSERT INTO reservations (name, phone, pickup, destination, datetime, message) VALUES
('Jean Dupont', '+33 6 12 34 56 78', '10 Rue de la Gare, Villerupt', 'Aéroport de Luxembourg', '2024-12-25 10:00:00', 'Besoin d\'aide pour les bagages'),
('Marie Martin', '+33 6 98 76 54 32', 'Thionville Centre', 'Gare SNCF Thionville', '2024-12-26 14:30:00', NULL),
('Pierre Dubois', '+33 7 11 22 33 44', 'Longwy', 'Luxembourg Ville', '2024-12-27 08:00:00', 'Transport médical'),
('Sophie Bernard', '+33 6 55 44 33 22', 'Villerupt', 'Metz-Nancy Aéroport', '2024-12-28 06:00:00', 'Vol à 9h00'),
('Luc Petit', '+33 7 88 99 00 11', 'Thionville', 'Paris CDG', '2024-12-29 05:00:00', 'Longue distance');

-- Afficher les réservations
SELECT * FROM reservations ORDER BY datetime DESC;
