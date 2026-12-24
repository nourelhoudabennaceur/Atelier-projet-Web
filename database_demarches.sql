-- CIVLINK - Module Démarches : exactement deux entités gérées.
-- À importer dans civlink_auth APRÈS database_administrations.sql.
-- Pour une ancienne installation, sauvegarder la base puis exécuter d'abord
-- migration_demarches_deux_entites.sql.
CREATE DATABASE IF NOT EXISTS civlink_auth CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE civlink_auth;

CREATE TABLE IF NOT EXISTS demarche (
  idDemarche INT AUTO_INCREMENT PRIMARY KEY,
  idAdministration INT NOT NULL,
  titre VARCHAR(180) NOT NULL,
  description TEXT NOT NULL,
  categorie VARCHAR(100) NOT NULL,
  delai VARCHAR(120) NOT NULL,
  etapes TEXT NOT NULL,
  actif TINYINT(1) NOT NULL DEFAULT 1,
  INDEX idx_demarche_admin (idAdministration),
  CONSTRAINT fk_demarche_administration FOREIGN KEY (idAdministration)
    REFERENCES administration(idAdministration) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS document_requis (
  idDocument INT AUTO_INCREMENT PRIMARY KEY,
  idDemarche INT NOT NULL,
  nom VARCHAR(180) NOT NULL,
  description TEXT NULL,
  fichier VARCHAR(255) NULL,
  actif TINYINT(1) NOT NULL DEFAULT 1,
  INDEX idx_document_demarche (idDemarche),
  CONSTRAINT fk_document_demarche FOREIGN KEY (idDemarche)
    REFERENCES demarche(idDemarche) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
