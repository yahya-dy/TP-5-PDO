CREATE DATABASE IF NOT EXISTS gestion_etudiants
    character set utf8mb4 collate utf8mb4_unicode_ci;
USE gestion_etudiants;
CREATE TABLE IF NOT EXISTS etudiants (
    id INT AUTO_INCREMENT PRIMARY KEY,
    cne VARCHAR(20) NOT NULL UNIQUE,
    nom VARCHAR(50) NOT NULL,
    prenom VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    filiere VARCHAR(50) NOT NULL,
    date_naissance DATE NULL,
    date_inscription DATETIME DEFAULT CURRENT_TIMESTAMP
);
INSERT INTO etudiants (cne,nom,prenom,email,filiere) VALUES
('E12345','Mbarki', 'yahya', 'yahya.mbarki@gmail.com', 'Informatique'),
('EE2345','vvvv', 'hanane', 'hanane.vvvv@gmail.com', 'Mathematique'),
('E98765','rrrr', 'mouad', 'mouad.rrrr@gmail.com', 'Physique');

