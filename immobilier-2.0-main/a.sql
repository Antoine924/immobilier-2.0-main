CREATE DATABASE OmnesImmobilierReasearch;
USE OmnesImmobilierReasearch;

CREATE TABLE Properties (
    PropertyID INT AUTO_INCREMENT PRIMARY KEY,
    Category ENUM('Immobilier Résidentiel', 'Immobilier Commercial', 'Terrain', 'Appartement à Louer') NOT NULL,
    Title VARCHAR(255) NOT NULL,
    Description TEXT NOT NULL,
    City VARCHAR(100),
    ImageURL VARCHAR(255),
    ContactURL VARCHAR(255)
);

INSERT INTO Properties (Category, Title, Description, City, ImageURL, ContactURL)
VALUES ('Immobilier Résidentiel', 'Maison Familiale', 'Située en plein coeur du centre-ville, cette maison de 75 m² offre un salon spacieux...', 'Paris', 'images/maison.jpg', 'contact.html'),
       ('Immobilier Commercial', 'Bureau Commercial', 'Grand espace de bureaux modulable dans un bâtiment industriel rénové...', 'Lyon', 'images/bureau.jpg', 'contact.html'),
       ('Terrain', 'Terrain à Bâtir', 'Terrain vacant prêt pour construction situé en périphérie de ville...', 'Marseille', 'images/terrain.jpg', 'contact.html'),
       ('Appartement à Louer', 'Appartement en Ville', 'Appartement de 90 m² offrant un espace de vie ouvert et lumineux...', 'Nice', 'images/appartement.jpg', 'contact.html');
