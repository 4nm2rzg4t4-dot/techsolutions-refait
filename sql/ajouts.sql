-- Tables ajoutées pour le cahier des charges (actualités et formulaire de contact)

CREATE TABLE IF NOT EXISTS actualites (
  id INT AUTO_INCREMENT PRIMARY KEY,
  titre VARCHAR(100) NOT NULL,
  contenu VARCHAR(1000) NOT NULL,
  date_publication VARCHAR(10) NOT NULL
);

CREATE TABLE IF NOT EXISTS messages (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL,
  sujet VARCHAR(100) NOT NULL,
  message VARCHAR(1000) NOT NULL,
  date_envoi VARCHAR(10) NOT NULL
);

INSERT INTO actualites (titre, contenu, date_publication) VALUES
('Nouveau partenariat avec la CCI de Brive', 'TechSolutions accompagne désormais les entreprises adhérentes de la CCI dans la sécurisation de leur réseau informatique.', '15/10/2026'),
('Un poste adapté pour notre support client', 'Nous avons équipé un poste de travail avec une plage braille et un logiciel de lecture d''écran pour un collaborateur en situation de handicap visuel.', '05/11/2026'),
('Cybersécurité : les bons réflexes', 'Mots de passe solides, sauvegardes régulières, mises à jour : nos techniciens animent des ateliers gratuits pour nos clients chaque mois.', '01/12/2026');
