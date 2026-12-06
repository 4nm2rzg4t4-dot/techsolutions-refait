-- Base techsolutions : table des utilisateurs et comptes de départ (script du TP 10, partie F)

DROP TABLE IF EXISTS utilisateurs;

CREATE TABLE utilisateurs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  identifiant VARCHAR(30) NOT NULL UNIQUE,
  mot_de_passe VARCHAR(255) NOT NULL,
  prenom VARCHAR(50) NOT NULL,
  nom VARCHAR(50) NOT NULL,
  service VARCHAR(50) NOT NULL,
  role VARCHAR(10) NOT NULL
);

INSERT INTO utilisateurs (identifiant, mot_de_passe, prenom, nom, service, role) VALUES
('mdurand', '$2y$10$8efjRCz/DQeIi.6TCqPPiO8crX84acHbKe5wGV3T7BUlzpMe9hxWW', 'Martin', 'Durand', 'Informatique', 'admin'),
('jmoreau', '$2y$10$1IFUf30NlciWsBb8xFLg9.kTYUnMTqP0FaDi.KjUy7Y25CPXf8TuC', 'Julie', 'Moreau', 'Accueil', 'salarie'),
('kbenali', '$2y$10$UO.SaAKfiqvt2W8mp1D/p.27S8WG8z3JwLhxp4nF5GenoAkGJdAgy', 'Karim', 'Benali', 'Comptabilité', 'salarie'),
('lpetit', '$2y$10$NJIWyOzQtnhvcv2mGg5QSu8tHELE9eLAu3stQZsDG7snVsZa3H8ta', 'Lucas', 'Petit', 'Technique', 'salarie'),
('sgarcia', '$2y$10$wzb3foPXxWIwXVfeKFfoFe36ZfvudcSMGGCvWeXyNEF/p6zp7CVt2', 'Sofia', 'Garcia', 'Technique', 'salarie'),
('tleroy', '$2y$10$DrqrZQW59A.pw1MjyXbUyOKy4Zrlu9ANcn0H8uIB52QHoVlaLxBI6', 'Thomas', 'Leroy', 'Technique', 'salarie'),
('cfontaine', '$2y$10$70dy1amCh9Jiv9Vn7KkNbeDHqZvojxg.U1OYq2HqUPZUrHfuVcYYW', 'Camille', 'Fontaine', 'Commercial', 'salarie'),
('nrousseau', '$2y$10$YhRrClnD4ZYuOtgkEwLCreoE/oGIbe6AFr58Q21flkw7Up8Nm2jBa', 'Nadia', 'Rousseau', 'Commercial', 'salarie');
