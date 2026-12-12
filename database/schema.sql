--Création de la base, des tables et des contraintes

CREATE DATABASE IF NOT EXISTS cabinet_dentaire
  CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE cabinet_dentaire;

CREATE TABLE IF NOT EXISTS utilisateurs (
    id INT(11) NOT NULL AUTO_INCREMENT,
    nom VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    mot_de_passe_hash VARCHAR(255) NOT NULL,
    role VARCHAR(30) NOT NULL DEFAULT 'admin',
    PRIMARY KEY (id),
    UNIQUE KEY uq_utilisateurs_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS patients (
    id INT(11) NOT NULL AUTO_INCREMENT,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    telephone VARCHAR(30) NOT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_patients_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS services (
    id INT(11) NOT NULL AUTO_INCREMENT,
    nom VARCHAR(150) NOT NULL,
    description TEXT NOT NULL,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS rendez_vous (
    id INT(11) NOT NULL AUTO_INCREMENT,
    patient_id INT(11) NOT NULL,
    service_id INT(11) NOT NULL,
    date_heure DATETIME NOT NULL,
    statut VARCHAR(30) NOT NULL DEFAULT 'en_attente',
    motif TEXT NOT NULL,
    PRIMARY KEY (id),
    KEY idx_rendez_vous_patient_id (patient_id),
    KEY idx_rendez_vous_service_id (service_id),
    KEY idx_rendez_vous_date_heure (date_heure),
    CONSTRAINT fk_rendez_vous_patient FOREIGN KEY (patient_id) REFERENCES patients(id),
    CONSTRAINT fk_rendez_vous_service FOREIGN KEY (service_id) REFERENCES services(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS actualites (
    id INT(11) NOT NULL AUTO_INCREMENT,
    utilisateur_id INT(11) NOT NULL,
    titre VARCHAR(200) NOT NULL,
    contenu TEXT NOT NULL,
    date_publication DATE NOT NULL,
    PRIMARY KEY (id),
    KEY idx_actualites_utilisateur_id (utilisateur_id),
    CONSTRAINT fk_actualites_utilisateur FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS horaires_ouverture (
    id INT(11) NOT NULL AUTO_INCREMENT,
    utilisateur_id INT(11) NOT NULL,
    jour VARCHAR(20) NOT NULL,
    heure_debut TIME NOT NULL,
    heure_fin TIME NOT NULL,
    PRIMARY KEY (id),
    KEY idx_horaires_utilisateur_id (utilisateur_id),
    CONSTRAINT fk_horaires_utilisateur FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
