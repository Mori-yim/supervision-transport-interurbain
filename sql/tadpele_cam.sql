-- ============================================================================
-- TADPELE CAM - Plateforme de supervision du transport interurbain
-- Base de donnees : tadpele_cam
-- Moteur : MySQL 8.0+ / MariaDB 10.4+
-- Auteur : Mori - Universite de Douala
-- ============================================================================

-- On supprime la base si elle existe deja, pour repartir sur une base propre
DROP DATABASE IF EXISTS tadpele_cam;
CREATE DATABASE tadpele_cam CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE tadpele_cam;

-- ============================================================================
-- TABLE : sites
-- Represente chaque site logistique (carriere, depot de ciment, station, etc.)
-- C'est la table racine : tout le reste (camions, chauffeurs, pesees) est
-- rattache a un site precis.
-- ============================================================================
CREATE TABLE sites (
    id_site INT AUTO_INCREMENT PRIMARY KEY,
    nom_site VARCHAR(100) NOT NULL,            -- Ex : "Site Douala - Bonaberi"
    ville VARCHAR(100) NOT NULL,
    adresse VARCHAR(255) NOT NULL,
    latitude DECIMAL(10, 7) NOT NULL,           -- Coordonnee GPS du site (pour la carte)
    longitude DECIMAL(10, 7) NOT NULL,
    type_site ENUM('carriere', 'depot_ciment', 'station_carburant', 'usine', 'autre') NOT NULL,
    capacite_max_camions INT DEFAULT 50,        -- Capacite d'accueil du site
    statut ENUM('actif', 'en_maintenance', 'ferme') DEFAULT 'actif',
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================================================
-- TABLE : utilisateurs
-- Regroupe les 3 profils de connexion : admin, chef_site, partenaire
-- Le champ "role" pilote tous les controles d'acces de l'application.
-- ============================================================================
CREATE TABLE utilisateurs (
    id_utilisateur INT AUTO_INCREMENT PRIMARY KEY,
    nom_complet VARCHAR(150) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL,         -- Stocke avec password_hash() - jamais en clair
    role ENUM('admin', 'chef_site', 'partenaire') NOT NULL,
    telephone VARCHAR(20),
    photo_profil VARCHAR(255) DEFAULT 'default-avatar.png',
    id_site INT NULL,                            -- NULL pour admin/partenaire global, rempli pour un chef de site
    entreprise_partenaire VARCHAR(150) NULL,      -- Rempli uniquement si role = partenaire
    statut_compte ENUM('actif', 'suspendu') DEFAULT 'actif',
    derniere_connexion DATETIME NULL,
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_site) REFERENCES sites(id_site) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ============================================================================
-- TABLE : chauffeurs
-- Identite complete de chaque chauffeur, independamment des camions
-- (un chauffeur peut conduire plusieurs camions dans le temps).
-- ============================================================================
CREATE TABLE chauffeurs (
    id_chauffeur INT AUTO_INCREMENT PRIMARY KEY,
    matricule_chauffeur VARCHAR(20) NOT NULL UNIQUE,  -- Ex : CH-2026-001
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    numero_cni VARCHAR(50) NOT NULL UNIQUE,            -- Carte Nationale d'Identite
    numero_permis VARCHAR(50) NOT NULL UNIQUE,
    categorie_permis VARCHAR(10) NOT NULL,             -- Ex : C, CE
    date_expiration_permis DATE NOT NULL,
    telephone VARCHAR(20) NOT NULL,
    photo VARCHAR(255) DEFAULT 'default-driver.png',
    anciennete_annees INT DEFAULT 0,
    note_securite DECIMAL(3,1) DEFAULT 10.0,           -- Note sur 10 (baisse en cas d'incident)
    statut ENUM('disponible', 'en_mission', 'repos', 'suspendu') DEFAULT 'disponible',
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================================================
-- TABLE : camions
-- Fiche technique de chaque camion de la flotte, avec son site de rattachement.
-- ============================================================================
CREATE TABLE camions (
    id_camion INT AUTO_INCREMENT PRIMARY KEY,
    immatriculation VARCHAR(20) NOT NULL UNIQUE,       -- Ex : LT 1234 CM
    marque VARCHAR(50) NOT NULL,
    modele VARCHAR(50) NOT NULL,
    type_marchandise ENUM('ciment', 'carburant', 'materiaux', 'mixte') NOT NULL,
    tonnage_max DECIMAL(6,2) NOT NULL,                  -- Charge utile maximale en tonnes
    capacite_reservoir_litres INT DEFAULT 400,          -- Capacite du reservoir de carburant
    niveau_carburant_pourcentage DECIMAL(5,2) DEFAULT 100.00, -- 0 a 100 %
    id_site_rattachement INT NOT NULL,
    annee_mise_en_service YEAR,
    statut ENUM('disponible', 'en_route', 'en_chargement', 'en_maintenance', 'hors_service') DEFAULT 'disponible',
    date_derniere_revision DATE NULL,
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_site_rattachement) REFERENCES sites(id_site) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================================================
-- TABLE : caisses_camera (cameras de surveillance)
-- Chaque site dispose de plusieurs cameras a des points strategiques.
-- ============================================================================
CREATE TABLE cameras (
    id_camera INT AUTO_INCREMENT PRIMARY KEY,
    id_site INT NOT NULL,
    nom_camera VARCHAR(100) NOT NULL,        -- Ex : "Entree principale", "Zone de pesee"
    emplacement VARCHAR(150) NOT NULL,
    url_flux VARCHAR(255) NULL,              -- URL du flux video (simule en demo)
    image_apercu VARCHAR(255) NOT NULL,      -- Image fixe utilisee comme apercu/mockup
    statut ENUM('en_ligne', 'hors_ligne', 'maintenance') DEFAULT 'en_ligne',
    FOREIGN KEY (id_site) REFERENCES sites(id_site) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================================================
-- TABLE : mouvements
-- Coeur metier de l'application : chaque entree/sortie de camion sur un site.
-- Permet de savoir QUI conduit, QUOI transporte, QUAND, et COMBIEN (tonnage).
-- ============================================================================
CREATE TABLE mouvements (
    id_mouvement INT AUTO_INCREMENT PRIMARY KEY,
    id_camion INT NOT NULL,
    id_chauffeur INT NOT NULL,
    id_site INT NOT NULL,
    type_mouvement ENUM('entree', 'sortie') NOT NULL,
    date_heure DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    tonnage_bascule DECIMAL(6,2) NULL,            -- Poids releve a la bascule (NULL si pas encore pese)
    niveau_carburant_releve DECIMAL(5,2) NULL,    -- % de carburant au moment du mouvement
    destination VARCHAR(150) NULL,                -- Pour les sorties : ou va le camion
    observation TEXT NULL,                        -- Remarques du chef de site (anomalie, retard...)
    enregistre_par INT NOT NULL,                  -- id_utilisateur du chef de site qui a saisi
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_camion) REFERENCES camions(id_camion) ON DELETE CASCADE,
    FOREIGN KEY (id_chauffeur) REFERENCES chauffeurs(id_chauffeur) ON DELETE CASCADE,
    FOREIGN KEY (id_site) REFERENCES sites(id_site) ON DELETE CASCADE,
    FOREIGN KEY (enregistre_par) REFERENCES utilisateurs(id_utilisateur) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================================================
-- TABLE : positions_gps
-- Historique des positions GPS des chauffeurs en mission (mises a jour
-- regulieres pendant un trajet). Permet le suivi temps reel sur la carte.
-- ============================================================================
CREATE TABLE positions_gps (
    id_position INT AUTO_INCREMENT PRIMARY KEY,
    id_camion INT NOT NULL,
    id_chauffeur INT NOT NULL,
    latitude DECIMAL(10,7) NOT NULL,
    longitude DECIMAL(10,7) NOT NULL,
    vitesse_kmh DECIMAL(5,2) DEFAULT 0,
    date_heure_position DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_camion) REFERENCES camions(id_camion) ON DELETE CASCADE,
    FOREIGN KEY (id_chauffeur) REFERENCES chauffeurs(id_chauffeur) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================================================
-- TABLE : alertes
-- Genere automatiquement (ou manuellement) des alertes operationnelles :
-- carburant bas, surcharge a la bascule, permis expire, exces de vitesse...
-- ============================================================================
CREATE TABLE alertes (
    id_alerte INT AUTO_INCREMENT PRIMARY KEY,
    id_site INT NOT NULL,
    id_camion INT NULL,
    id_chauffeur INT NULL,
    type_alerte ENUM('carburant_bas', 'surcharge', 'permis_expire', 'vitesse_excessive', 'maintenance_requise', 'anomalie_site') NOT NULL,
    niveau_gravite ENUM('info', 'avertissement', 'critique') DEFAULT 'avertissement',
    message VARCHAR(255) NOT NULL,
    est_lue BOOLEAN DEFAULT FALSE,
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_site) REFERENCES sites(id_site) ON DELETE CASCADE,
    FOREIGN KEY (id_camion) REFERENCES camions(id_camion) ON DELETE SET NULL,
    FOREIGN KEY (id_chauffeur) REFERENCES chauffeurs(id_chauffeur) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ============================================================================
-- TABLE : journal_activite
-- Tracabilite de toutes les actions sensibles (qui a fait quoi et quand).
-- Indispensable pour une application "tres securisee" en milieu bancaire.
-- ============================================================================
CREATE TABLE journal_activite (
    id_journal INT AUTO_INCREMENT PRIMARY KEY,
    id_utilisateur INT NOT NULL,
    action VARCHAR(150) NOT NULL,             -- Ex : "Connexion", "Ajout camion", "Modification chauffeur"
    details TEXT NULL,
    adresse_ip VARCHAR(45) NULL,
    date_action TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_utilisateur) REFERENCES utilisateurs(id_utilisateur) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================================================
-- DONNEES DE DEMONSTRATION
-- ============================================================================

-- -- Sites --
INSERT INTO sites (nom_site, ville, adresse, latitude, longitude, type_site, capacite_max_camions) VALUES
('Site Douala - Bonaberi', 'Douala', 'Zone Industrielle de Bonaberi', 4.0653, 9.6847, 'depot_ciment', 60),
('Site Yaounde - Nsam', 'Yaounde', 'Carrefour Nsam, Route de Mbankomo', 3.8480, 11.4920, 'carriere', 40),
('Station Carburant Bafoussam', 'Bafoussam', 'Axe lourd Bafoussam-Bandjoun', 5.4737, 10.4179, 'station_carburant', 25);

-- -- Utilisateurs (mot de passe en clair pour la demo : "Tadpele2026!") --
-- Le hash ci-dessous correspond a password_hash('Tadpele2026!', PASSWORD_BCRYPT)
-- Hash verifie et compatible avec password_verify() de PHP
INSERT INTO utilisateurs (nom_complet, email, mot_de_passe, role, telephone, id_site, entreprise_partenaire) VALUES
('Junior Mori', 'admin@tadpele.cm', '$2y$10$r4mwmYU25PaC2PzIW/lBP.618RvYqitpX7vSs7Bl.d3nPvSPwmI5u', 'admin', '+237 690 00 00 01', NULL, NULL),
('Patrick Ekani', 'chef.bonaberi@tadpele.cm', '$2y$10$r4mwmYU25PaC2PzIW/lBP.618RvYqitpX7vSs7Bl.d3nPvSPwmI5u', 'chef_site', '+237 677 12 34 56', 1, NULL),
('Brigitte Mballa', 'chef.nsam@tadpele.cm', '$2y$10$r4mwmYU25PaC2PzIW/lBP.618RvYqitpX7vSs7Bl.d3nPvSPwmI5u', 'chef_site', '+237 699 87 65 43', 2, NULL),
('BGFI Bank Cameroun', 'partenaire@bgfibank.cm', '$2y$10$r4mwmYU25PaC2PzIW/lBP.618RvYqitpX7vSs7Bl.d3nPvSPwmI5u', 'partenaire', '+237 233 42 00 00', NULL, 'BGFI Bank Cameroun');

-- -- Chauffeurs --
INSERT INTO chauffeurs (matricule_chauffeur, nom, prenom, numero_cni, numero_permis, categorie_permis, date_expiration_permis, telephone, anciennete_annees, note_securite, statut) VALUES
('CH-2026-001', 'Ondoa', 'Jean-Baptiste', '110045678901', 'PERM-22-44871', 'CE', '2027-08-15', '+237 691 22 33 44', 8, 9.5, 'en_mission'),
('CH-2026-002', 'Fotso', 'Marcelline', '110078912345', 'PERM-21-39245', 'CE', '2026-12-01', '+237 678 55 66 77', 5, 9.0, 'en_mission'),
('CH-2026-003', 'Bilong', 'Etienne', '110099887766', 'PERM-23-51029', 'C', '2027-03-20', '+237 696 11 22 33', 3, 8.5, 'disponible');

-- -- Camions --
INSERT INTO camions (immatriculation, marque, modele, type_marchandise, tonnage_max, capacite_reservoir_litres, niveau_carburant_pourcentage, id_site_rattachement, annee_mise_en_service, statut) VALUES
('LT 1234 CM', 'MAN', 'TGS 33.440', 'ciment', 32.00, 400, 78.50, 1, 2021, 'en_route'),
('LT 5678 CM', 'Mercedes-Benz', 'Actros 3344', 'carburant', 28.00, 600, 45.00, 3, 2020, 'en_route'),
('LT 9012 CM', 'Scania', 'P410', 'materiaux', 30.00, 450, 92.00, 2, 2022, 'en_chargement');

-- -- Cameras (apercus mockup) --
INSERT INTO cameras (id_site, nom_camera, emplacement, image_apercu, statut) VALUES
(1, 'Entree principale', 'Portail Nord', 'camera-entree.jpg', 'en_ligne'),
(1, 'Zone de pesee', 'Pont-bascule', 'camera-bascule.jpg', 'en_ligne'),
(2, 'Aire de chargement', 'Carriere Sud', 'camera-chargement.jpg', 'en_ligne'),
(3, 'Cuves de stockage', 'Zone stockage carburant', 'camera-cuves.jpg', 'hors_ligne');

-- -- Mouvements (historique) --
INSERT INTO mouvements (id_camion, id_chauffeur, id_site, type_mouvement, tonnage_bascule, niveau_carburant_releve, destination, enregistre_par) VALUES
(1, 1, 1, 'sortie', 31.80, 80.00, 'Yaounde - Chantier Olembe', 2),
(3, 3, 2, 'entree', NULL, 92.00, NULL, 3),
(2, 2, 3, 'sortie', 27.50, 60.00, 'Bafoussam - Station Total Tamdja', 2);

-- -- Positions GPS (simulation de trajet) --
INSERT INTO positions_gps (id_camion, id_chauffeur, latitude, longitude, vitesse_kmh) VALUES
(1, 1, 4.0511, 9.7679, 62.5),
(1, 1, 4.0890, 10.1245, 58.0),
(2, 2, 4.9500, 9.9000, 71.0);

-- -- Alertes --
INSERT INTO alertes (id_site, id_camion, id_chauffeur, type_alerte, niveau_gravite, message) VALUES
(3, 2, 2, 'carburant_bas', 'avertissement', 'Niveau de carburant sous le seuil de 50% pour LT 5678 CM'),
(2, NULL, NULL, 'anomalie_site', 'critique', 'Camera "Cuves de stockage" hors ligne depuis 2 heures');
