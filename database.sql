-- Active: 1796974024658@@127.0.0.1@3306@workspace_iut
-- Active: 1796973529878@@127.0.0.1@3306
-- =====================================================================
-- WorkSpace IUT : réinitialisation complète de la base + jeu de données
-- Mot de passe pour tous les comptes : password123
-- =====================================================================

CREATE DATABASE IF NOT EXISTS workspace_iut CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE workspace_iut;

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS reservations;
DROP TABLE IF EXISTS espaces;
DROP TABLE IF EXISTS users;
SET FOREIGN_KEY_CHECKS = 1;

-- a. Utilisateurs
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    date_inscription TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- b. Espaces (salles / bureaux)
CREATE TABLE espaces (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    capacite INT NOT NULL,
    tarif_horaire DECIMAL(6,2) NOT NULL,
    equipements VARCHAR(255)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- c. Réservations
CREATE TABLE reservations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    espace_id INT NOT NULL,
    utilisateur_id INT NOT NULL,
    date_reservation DATE NOT NULL,
    duree INT NOT NULL,
    options VARCHAR(255),
    prix_total DECIMAL(8,2) NOT NULL,
    CONSTRAINT fk_reservations_espace FOREIGN KEY (espace_id) REFERENCES espaces(id) ON DELETE CASCADE,
    CONSTRAINT fk_reservations_user FOREIGN KEY (utilisateur_id) REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT uq_espace_date UNIQUE (espace_id, date_reservation),
    INDEX idx_reservations_user (utilisateur_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Jeu de données allégé
-- ---------------------------------------------------------------------

-- 3 utilisateurs (mot de passe : password123)
-- id 1 : compte principal avec réservations | id 2 : compte vierge | id 3 : test XSS
INSERT INTO users (id, nom, email, password, date_inscription) VALUES
(1, 'Alice Martin', 'alice@iut.fr', '$2y$10$SkTwA9jhKyWt9VCcqCAAb.L3tRFMxjUhbHcyQNZeoWYaOn19dkeyO', DATE_SUB(NOW(), INTERVAL 30 DAY)),
(2, 'Zoé Sansresa', 'zoe@iut.fr', '$2y$10$JynjzoVzhmvPQIBRqfZekuhy.NqFrmCGHCNQc2F7u8XKvVoB/za/K', DATE_SUB(NOW(), INTERVAL 15 DAY)),
(3, '<script>alert("XSS")</script> Testeur', 'xss@iut.fr', '$2y$10$Co.cmXpYbJ2d1LDpIFoaXecXfd4Ad/3VgA7MCB9vdFP5VB0qj38kq', DATE_SUB(NOW(), INTERVAL 5 DAY));

-- 6 espaces (capacité 1 à 50, tarif 6 à 50 €/h pour tester les filtres JS)
INSERT INTO espaces (id, nom, capacite, tarif_horaire, equipements) VALUES
(1, 'Bureau Solo', 1, 6.00, 'Bureau, chaise ergonomique, Wi-Fi'),
(2, 'Box Focus', 3, 12.00, 'Cabine insonorisée, écran 24", Wi-Fi'),
(3, 'Salle Agile', 8, 20.00, 'Tableau blanc, écran 4K, Wi-Fi'),
(4, 'Open Space Créatif', 12, 15.00, 'Mobilier modulable, imprimante, Wi-Fi'),
(5, 'Salle Formation', 20, 40.00, 'Vidéoprojecteur, 20 postes, paperboard'),
(6, 'Auditorium', 50, 50.00, 'Scène, sono, captation vidéo, 50 places');

-- 8 réservations (historique passé + créneaux futurs pour tester l'anti-conflit et l'annulation)
INSERT INTO reservations (espace_id, utilisateur_id, date_reservation, duree, options, prix_total) VALUES
(1, 1, DATE_SUB(CURDATE(), INTERVAL 10 DAY), 4, '', 24.00),
(2, 1, DATE_SUB(CURDATE(), INTERVAL 3 DAY), 2, 'ecran,cafe', 35.00),
(3, 1, DATE_ADD(CURDATE(), INTERVAL 2 DAY), 4, 'ecran', 85.00),
(4, 1, DATE_ADD(CURDATE(), INTERVAL 5 DAY), 2, 'cafe', 36.00),
(5, 1, DATE_ADD(CURDATE(), INTERVAL 10 DAY), 6, 'ecran,cafe', 263.00),
(6, 3, DATE_ADD(CURDATE(), INTERVAL 2 DAY), 3, '', 150.00),
(1, 3, DATE_ADD(CURDATE(), INTERVAL 7 DAY), 8, 'cafe', 72.00),
(3, 3, DATE_ADD(CURDATE(), INTERVAL 14 DAY), 2, '', 40.00);