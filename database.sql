CREATE DATABASE IF NOT EXISTS tp01_crud CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE tp01_crud;

CREATE TABLE IF NOT EXISTS etudiants (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    filiere VARCHAR(120) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO etudiants (nom, email, filiere) VALUES
('Kamal Ait Hammou', 'kamal@example.com', 'Ingénierie des données et IA'),
('Sara Benali', 'sara@example.com', 'Génie informatique')
ON DUPLICATE KEY UPDATE nom = VALUES(nom);
