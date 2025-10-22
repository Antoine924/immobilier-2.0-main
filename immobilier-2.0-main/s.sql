-- Création de la base de données si elle n'existe pas
CREATE DATABASE IF NOT EXISTS OmnesImmobilier;
USE OmnesImmobilier;

-- Création de la table des agents
DROP TABLE IF EXISTS agents;
CREATE TABLE agents (
    agent_id INT AUTO_INCREMENT PRIMARY KEY,
    agent_name VARCHAR(255) NOT NULL,
    agent_email VARCHAR(255) NOT NULL,
    agent_phone VARCHAR(50),
    agent_photo VARCHAR(255),
    agent_specialty VARCHAR(255),
    agent_cv VARCHAR(255),
    work_days VARCHAR(255)
);

-- Création de la table des disponibilités
DROP TABLE IF EXISTS availability;
CREATE TABLE availability (
    availability_id INT AUTO_INCREMENT PRIMARY KEY,
    agent_id INT,
    available_date DATE,
    available_time TIME,
    FOREIGN KEY (agent_id) REFERENCES agents(agent_id)
);

-- Création de la table des rendez-vous confirmés
DROP TABLE IF EXISTS confirmed_appointments;
CREATE TABLE confirmed_appointments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    agent_id INT,
    appointment_date DATE,
    appointment_time TIME,
    FOREIGN KEY (agent_id) REFERENCES agents(agent_id)
);

-- Insertion des agents pour chaque catégorie
-- Immobilier Résidentiel
INSERT INTO agents (agent_name, agent_email, agent_phone, agent_photo, agent_specialty, agent_cv, work_days) VALUES
('Jean-Pierre SEGADO', 'jean-pierre.segado@omnesimmobilier.fr', '+33 01 23 45 67 89', 'images/jean-pierre.jpg', 'Immobilier Résidentiel', 'cvs/jean-pierre.pdf', 'Du lundi au vendredi'),
('Anna Martin', 'anna.martin@omnesimmobilier.fr', '+33 01 23 45 67 90', 'images/anna.jpg', 'Immobilier Résidentiel', 'cvs/anna.pdf', 'Du lundi au vendredi'),
('Lucas Dupont', 'lucas.dupont@omnesimmobilier.fr', '+33 01 23 45 67 91', 'images/lucas.jpg', 'Immobilier Résidentiel', 'cvs/lucas.pdf', 'Du lundi au vendredi'),
('Sophie Leroy', 'sophie.leroy@omnesimmobilier.fr', '+33 01 23 45 67 92', 'images/sophie.jpg', 'Immobilier Résidentiel', 'cvs/sophie.pdf', 'Du lundi au vendredi'),
('Maxime Moreau', 'maxime.moreau@omnesimmobilier.fr', '+33 01 23 45 67 93', 'images/maxime.jpg', 'Immobilier Résidentiel', 'cvs/maxime.pdf', 'Du lundi au vendredi');

-- Immobilier Commercial
INSERT INTO agents (agent_name, agent_email, agent_phone, agent_photo, agent_specialty, agent_cv, work_days) VALUES
('Marie Curie', 'marie.curie@omnesimmobilier.fr', '+33 01 23 45 68 90', 'images/marie.jpg', 'Immobilier Commercial', 'cvs/marie.pdf', 'Du lundi au vendredi'),
('Charles Baudelaire', 'charles.baudelaire@omnesimmobilier.fr', '+33 01 23 45 68 91', 'images/charles.jpg', 'Immobilier Commercial', 'cvs/charles.pdf', 'Du lundi au vendredi'),
('Emilie Durkheim', 'emilie.durkheim@omnesimmobilier.fr', '+33 01 23 45 68 92', 'images/emilie.jpg', 'Immobilier Commercial', 'cvs/emilie.pdf', 'Du lundi au vendredi'),
('Gustave Flaubert', 'gustave.flaubert@omnesimmobilier.fr', '+33 01 23 45 68 93', 'images/gustave.jpg', 'Immobilier Commercial', 'cvs/gustave.pdf', 'Du lundi au vendredi'),
('Claire Lacombe', 'claire.lacombe@omnesimmobilier.fr', '+33 01 23 45 68 94', 'images/claire.jpg', 'Immobilier Commercial', 'cvs/claire.pdf', 'Du lundi au vendredi');

-- Terrains
INSERT INTO agents (agent_name, agent_email, agent_phone, agent_photo, agent_specialty, agent_cv, work_days) VALUES
('Henri Poincaré', 'henri.poincare@omnesimmobilier.fr', '+33 01 23 45 69 91', 'images/henri.jpg', 'Terrains', 'cvs/henri.pdf', 'Du lundi au vendredi'),
('Alice Johnson', 'alice.johnson@omnesimmobilier.fr', '+33 01 24 45 67 89', 'images/alice.jpg', 'Terrains', 'cvs/alice.pdf', 'Du lundi au vendredi'),
('Bob Brown', 'bob.brown@omnesimmobilier.fr', '+33 01 25 45 68 90', 'images/bob.jpg', 'Terrains', 'cvs/bob.pdf', 'Du lundi au vendredi'),
('Clara Newton', 'clara.newton@omnesimmobilier.fr', '+33 01 26 45 69 91', 'images/clara.jpg', 'Terrains', 'cvs/clara.pdf', 'Du lundi au vendredi'),
('David Hilbert', 'david.hilbert@omnesimmobilier.fr', '+33 01 27 45 70 92', 'images/david.jpg', 'Terrains', 'cvs/david.pdf', 'Du lundi au vendredi');

-- Appartements à louer
INSERT INTO agents (agent_name, agent_email, agent_phone, agent_photo, agent_specialty, agent_cv, work_days) VALUES
('Sophie Germain', 'sophie.germain@omnesimmobilier.fr', '+33 01 23 45 70 92', 'images/sophie.jpg', 'Appartements à louer', 'cvs/sophie.pdf', 'Du lundi au vendredi'),
('Lisa Meitner', 'lisa.meitner@omnesimmobilier.fr', '+33 01 24 45 70 93', 'images/lisa.jpg', 'Appartements à louer', 'cvs/lisa.pdf', 'Du lundi au vendredi'),
('Nils Bohr', 'nils.bohr@omnesimmobilier.fr', '+33 01 25 45 70 94', 'images/nils.jpg', 'Appartements à louer', 'cvs/nils.pdf', 'Du lundi au vendredi'),
('Marie Tharp', 'marie.tharp@omnesimmobilier.fr', '+33 01 26 45 70 95', 'images/marie_tharp.jpg', 'Appartements à louer', 'cvs/marie_tharp.pdf', 'Du lundi au vendredi'),
('Erwin Schrödinger', 'erwin.schrodinger@omnesimmobilier.fr', '+33 01 27 45 70 96', 'images/erwin.jpg', 'Appartements à louer', 'cvs/erwin.pdf', 'Du lundi au vendredi');

-- Investissements immobiliers
INSERT INTO agents (agent_name, agent_email, agent_phone, agent_photo, agent_specialty, agent_cv, work_days) VALUES
('Blaise Pascal', 'blaise.pascal@omnesimmobilier.fr', '+33 01 23 45 71 93', 'images/blaise.jpg', 'Investissements immobiliers', 'cvs/blaise.pdf', 'Du lundi au vendredi'),
('Ada Lovelace', 'ada.lovelace@omnesimmobilier.fr', '+33 01 24 45 71 94', 'images/ada.jpg', 'Investissements immobiliers', 'cvs/ada.pdf', 'Du lundi au vendredi'),
('Alan Turing', 'alan.turing@omnesimmobilier.fr', '+33 01 25 45 71 95', 'images/alan.jpg', 'Investissements immobiliers', 'cvs/alan.pdf', 'Du lundi au vendredi'),
('Richard Feynman', 'richard.feynman@omnesimmobilier.fr', '+33 01 26 45 71 96', 'images/richard.jpg', 'Investissements immobiliers', 'cvs/richard.pdf', 'Du lundi au vendredi'),
('Niels Bohr', 'niels.bohr@omnesimmobilier.fr', '+33 01 27 45 71 97', 'images/niels.jpg', 'Investissements immobiliers', 'cvs/niels.pdf', 'Du lundi au vendredi');

-- Insérer des disponibilités pour chaque agent
INSERT INTO availability (agent_id, available_date, available_time) 
SELECT agent_id, available_date, available_time
FROM agents
CROSS JOIN (
    SELECT '2024-06-17' AS available_date UNION
    SELECT '2024-06-18' UNION
    SELECT '2024-06-19' UNION
    SELECT '2024-06-20' UNION
    SELECT '2024-06-21'
) AS dates
CROSS JOIN (
    SELECT '08:00' AS available_time UNION
    SELECT '08:30' UNION
    SELECT '09:00' UNION
    SELECT '09:30' UNION
    SELECT '10:00' UNION
    SELECT '10:30' UNION
    SELECT '11:00' UNION
    SELECT '11:30' UNION
    SELECT '12:00' UNION
    SELECT '12:30' UNION
    SELECT '13:00' UNION
    SELECT '13:30' UNION
    SELECT '14:00' UNION
    SELECT '14:30' UNION
    SELECT '15:00' UNION
    SELECT '15:30' UNION
    SELECT '16:00' UNION
    SELECT '16:30' UNION
    SELECT '17:00' UNION
    SELECT '17:30'
) AS times;
