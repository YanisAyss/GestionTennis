-- Rôles de l'application TennisClub et table historique RGPD
CREATE TABLE IF NOT EXISTS role (
    id_role INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(50) NOT NULL UNIQUE,
    description TEXT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS admin_role (
    id_admin INT NOT NULL,
    id_role INT NOT NULL,
    PRIMARY KEY (id_admin, id_role),
    CONSTRAINT fk_admin_role_admin FOREIGN KEY (id_admin) REFERENCES Admin(id_admin) ON DELETE CASCADE,
    CONSTRAINT fk_admin_role_role FOREIGN KEY (id_role) REFERENCES role(id_role) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insertion des rôles de base
INSERT IGNORE INTO role (nom, description) VALUES 
('Administrateur', 'Accès complet CRUD sur toutes les ressources'),
('Lecteur', 'Accès en lecture seule, champs sensibles masqués'),
('DPO', 'Délégué à la protection des données, accès à l\'historique RGPD');

-- Table historique pour l'archivage des licenciés supprimés (RGPD)
-- Utilisée par le trigger trg_licencie_delete défini dans phpMyAdmin
CREATE TABLE IF NOT EXISTS historique (
  id_historique INT AUTO_INCREMENT PRIMARY KEY,
  id_licencie INT,
  numero_licence VARCHAR(50),
  nom VARCHAR(100),
  prenom VARCHAR(100),
  email VARCHAR(100),
  adresse TEXT,
  date_naissance DATE,
  date_adhesion DATE,
  date_suppression DATETIME,
  motif_suppression VARCHAR(255),
  INDEX (date_suppression)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Optionnel : Attribuer le rôle Administrateur à l'admin existant
-- Décommenter et adapter l'ID si nécessaire
-- INSERT IGNORE INTO admin_role (id_admin, id_role) 
-- SELECT 1, id_role FROM role WHERE nom = 'Administrateur';
