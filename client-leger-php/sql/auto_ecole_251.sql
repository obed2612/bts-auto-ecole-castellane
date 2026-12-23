-- Schéma auto_ecole_251 — comptes de démonstration retirés avant publication GitHub.
-- Créez vos propres comptes en local. Données restantes : exemples fictifs.

-- Auto-école Castellane — Base auto_ecole_251 (23/12/2026)
-- Version réservation : Modele amélioré + Controleur + front index.php
-- + back-office admin.php. Compléments signalés : colonnes formule
-- (nom, description, prix, label, recommande), IDCANDIDAT nullable
-- (créneaux libres réservables), créneaux libres de démonstration,
-- casse des colonnes alignée sur le Modele et le front.
-- Comptes de démonstration (hors pages publiques) :
--   élève candidat    : emma.martin@exemple.fr / 123
-- Aucun compte « user » consultation seule dans cette version.
DROP DATABASE IF EXISTS auto_ecole_251;
CREATE DATABASE auto_ecole_251 CHARACTER SET utf8;
USE auto_ecole_251;

CREATE TABLE candidat (
  IDcandidat INT NOT NULL AUTO_INCREMENT,
  NOM VARCHAR(50) NULL, PRENOM VARCHAR(50) NULL, AGE INT NULL,
  EMAIL VARCHAR(100) NULL, MDP VARCHAR(255) NULL,
  type_user VARCHAR(20) NULL DEFAULT 'CANDIDAT',
  NUMERO_TELEPHONE VARCHAR(32) NULL,
  PRIMARY KEY (IDcandidat)
);
CREATE TABLE responsable (
  IDresponsable INT NOT NULL AUTO_INCREMENT,
  NOM VARCHAR(50) NULL, PRENOM VARCHAR(50) NULL,
  EMAIL VARCHAR(100) NULL, MDP VARCHAR(255) NULL,
  Type_User VARCHAR(20) NULL DEFAULT 'admin',
  NUMERO_TELEPHONE VARCHAR(32) NULL,
  PRIMARY KEY (IDresponsable)
);
CREATE TABLE moniteur (
  IDmoniteur INT NOT NULL AUTO_INCREMENT,
  NOM VARCHAR(50) NULL, PRENOM VARCHAR(50) NULL,
  EMAIL VARCHAR(100) NULL, MDP VARCHAR(255) NULL,
  Type_user VARCHAR(20) NULL DEFAULT 'MONITEUR',
  NUMERO_TELEPHONE VARCHAR(32) NULL, IDRESPONSABLE INT NOT NULL,
  PRIMARY KEY (IDmoniteur),
  CONSTRAINT fk_moniteur_responsable FOREIGN KEY (IDRESPONSABLE) REFERENCES responsable(IDresponsable)
);
CREATE TABLE vehicule (
  IDvehicule INT NOT NULL AUTO_INCREMENT,
  MARQUE VARCHAR(50) NULL, MODELE VARCHAR(50) NULL, IMMATRICULATION VARCHAR(20) NULL,
  PRIMARY KEY (IDvehicule)
);
CREATE TABLE lecon (
  IDlecon INT NOT NULL AUTO_INCREMENT,
  TYPE_DE_LECON VARCHAR(50) NULL, DESCRIPTION VARCHAR(255) NULL, TITRE VARCHAR(100) NULL,
  PRIMARY KEY (IDlecon)
);
CREATE TABLE examen (
  idexamen INT NOT NULL AUTO_INCREMENT,
  date_et_heure_examen VARCHAR(32) NULL, vehicule VARCHAR(32) NULL,
  TYPE_DE_PERMIS VARCHAR(20) NULL,
  PRIMARY KEY (idexamen)
);
CREATE TABLE formule (
  num_formule INT NOT NULL AUTO_INCREMENT,
  nom VARCHAR(100) NULL, description VARCHAR(255) NULL,
  prix DECIMAL(8,2) NULL, label VARCHAR(50) NULL, recommande TINYINT(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (num_formule)
);
CREATE TABLE plannings (
  IDPLANNING INT NOT NULL AUTO_INCREMENT,
  IDLECON INT NOT NULL, IDCANDIDAT INT NULL,
  DATEHEURDEBUT DATETIME NOT NULL, IDMONITEUR INT NOT NULL,
  DATEHEURFIN DATETIME NULL,
  ETAT ENUM('annule','valide','en attente') NOT NULL DEFAULT 'valide',
  PRIMARY KEY (IDPLANNING),
  CONSTRAINT fk_planning_lecon FOREIGN KEY (IDLECON) REFERENCES lecon(IDlecon),
  CONSTRAINT fk_planning_candidat FOREIGN KEY (IDCANDIDAT) REFERENCES candidat(IDcandidat),
  CONSTRAINT fk_planning_moniteur FOREIGN KEY (IDMONITEUR) REFERENCES moniteur(IDmoniteur)
);
CREATE TABLE mois (idannee_mois VARCHAR(7) NOT NULL PRIMARY KEY, mois VARCHAR(20));
CREATE TABLE km_effectuer (
  idkm_effectuer INT NOT NULL AUTO_INCREMENT, idvehicule INT NOT NULL,
  idannee_mois VARCHAR(7) NOT NULL, kilometrage INT NOT NULL,
  PRIMARY KEY (idkm_effectuer),
  CONSTRAINT fk_km_vehicule FOREIGN KEY (idvehicule) REFERENCES vehicule(IDvehicule),
  CONSTRAINT fk_km_mois FOREIGN KEY (idannee_mois) REFERENCES mois(idannee_mois)
);
CREATE TABLE passage_examen (
  idpassage_examen INT NOT NULL AUTO_INCREMENT, idexamen INT NOT NULL,
  idcandidat INT NOT NULL, date_et_heure_examen DATETIME NOT NULL,
  PRIMARY KEY (idpassage_examen),
  CONSTRAINT fk_passage_examen FOREIGN KEY (idexamen) REFERENCES examen(idexamen),
  CONSTRAINT fk_passage_candidat FOREIGN KEY (idcandidat) REFERENCES candidat(IDcandidat)
);

('Gedeon','Youcef','youcef.gedeon@exemple.fr','123','MONITEUR',NULL,1),
('Nicolas','Allan','allan.nicolas@exemple.fr','123','MONITEUR',NULL,1);
('Martin','Emma',19,'emma.martin@exemple.fr','123','CANDIDAT','0600000001'),
('Bernard','Lucas',21,'lucas.bernard@exemple.fr','123','CANDIDAT','0600000002'),
('Dubois','Lea',18,'lea.dubois@exemple.fr','123','CANDIDAT','0600000003'),
('Moreau','Hugo',23,'hugo.moreau@exemple.fr','123','CANDIDAT','0600000004');
INSERT INTO vehicule (MARQUE, MODELE, IMMATRICULATION) VALUES
('Renault','Clio','AB-123-CD'),('Peugeot','208','EF-456-GH');
INSERT INTO lecon (TYPE_DE_LECON, DESCRIPTION, TITRE) VALUES
('Conduite','Circulation en ville','Lecon conduite 1'),
('Code','Revision panneaux','Lecon code 1');
INSERT INTO examen (date_et_heure_examen, vehicule, TYPE_DE_PERMIS) VALUES
('2027-01-20 09:00','AB-123-CD','B'),('2027-01-22 14:00','EF-456-GH','B');
INSERT INTO formule (nom, description, prix, label, recommande) VALUES
('Starter','Code de la route inclus,20 heures de conduite,Moniteur diplômé d''État,Suivi pédagogique',499,'Essentiel',0),
('Confort','Code de la route inclus,30 heures de conduite,Moniteur attitré,Suivi personnalisé,Examen blanc offert',699,'Recommandé',1),
('Accéléré','Code de la route inclus,Heures illimitées,Formation 15 jours,Coach dédié,Priorité examen',899,'Premium',0);
-- Créneaux : 1 réservé Emma, 2 en attente, 3-5 libres réservables (IDCANDIDAT NULL)
INSERT INTO plannings (IDLECON, IDCANDIDAT, DATEHEURDEBUT, IDMONITEUR, DATEHEURFIN, ETAT) VALUES
(1,1,'2027-01-05 10:00:00',1,'2027-01-05 11:00:00','valide'),
(2,2,'2027-01-06 14:00:00',2,'2027-01-06 15:00:00','en attente'),
(1,NULL,'2027-01-12 10:00:00',1,'2027-01-12 11:00:00','valide'),
(2,NULL,'2027-01-13 14:00:00',2,'2027-01-13 15:00:00','valide'),
(1,NULL,'2027-01-14 09:00:00',1,'2027-01-14 10:00:00','valide');
INSERT INTO mois (idannee_mois, mois) VALUES ('2027-01','Janvier 2027'),('2027-02','Fevrier 2027');
INSERT INTO km_effectuer (idvehicule, idannee_mois, kilometrage) VALUES (1,'2027-01',45200),(2,'2027-01',31800);
INSERT INTO passage_examen (idexamen, idcandidat, date_et_heure_examen) VALUES
(1,1,'2027-01-20 09:00:00'),(2,2,'2027-01-22 14:00:00');
