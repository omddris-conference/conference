CREATE DATABASE IF NOT EXISTS conference_db CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE conference_db;

DROP TABLE IF EXISTS organisateurs;
DROP TABLE IF EXISTS conference_info;
DROP TABLE IF EXISTS programme;
DROP TABLE IF EXISTS intervenants;
DROP TABLE IF EXISTS inscriptions;
DROP TABLE IF EXISTS messages_contact;

CREATE TABLE organisateurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL,
    fonction VARCHAR(150),
    etablissement VARCHAR(200),
    photo VARCHAR(255)
);

CREATE TABLE conference_info (
    id INT PRIMARY KEY,
    titre VARCHAR(200) NOT NULL,
    theme VARCHAR(255),
    description TEXT,
    contexte TEXT,
    objectifs TEXT,
    public_cible TEXT,
    thematiques TEXT,
    date_debut DATETIME NOT NULL,
    date_fin DATETIME NOT NULL,
    lieu VARCHAR(200),
    adresse VARCHAR(255),
    latitude VARCHAR(20),
    longitude VARCHAR(20),
    capacite INT NULL,
    email VARCHAR(150),
    telephone VARCHAR(30),
    facebook VARCHAR(255),
    linkedin VARCHAR(255),
    instagram VARCHAR(255)
);

CREATE TABLE programme (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(200) NOT NULL,
    intervenant VARCHAR(150),
    salle VARCHAR(100) NOT NULL,
    jour DATE NOT NULL,
    heure_debut TIME NOT NULL,
    heure_fin TIME NOT NULL
);

CREATE TABLE intervenants (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(150) NOT NULL,
    photo VARCHAR(255),
    biographie TEXT,
    sujet VARCHAR(255)
);

CREATE TABLE inscriptions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    telephone VARCHAR(20) NOT NULL,
    organisation VARCHAR(200) NOT NULL,
    categorie VARCHAR(20) NOT NULL,
    sessions TEXT,
    attestation VARCHAR(255),
    statut VARCHAR(20) NOT NULL DEFAULT 'Pending',
    date_inscription DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE messages_contact (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    objet VARCHAR(200) NOT NULL,
    message TEXT NOT NULL,
    date_envoi DATETIME DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO organisateurs (id, nom, prenom, email, mot_de_passe, fonction, etablissement, photo) VALUES
(1, 'DRIS', 'Ouail Mohamed Djihad', 'ouail@conference.dz', '$2y$10$fjB53X8yhVo6X22JS1PmJetpzCO36Q/LSBjcEwJxHX6PSUKUIVd6G', 'General Chair', 'University of Constantine 2', NULL),
(2, 'RAHAL', 'Khalil', 'khalil@conference.dz', '$2y$10$fjB53X8yhVo6X22JS1PmJetpzCO36Q/LSBjcEwJxHX6PSUKUIVd6G', 'Communication Chair', 'University of Constantine 2', NULL),
(3, 'HARKAT', 'Abdessamed', 'abdessamed@conference.dz', '$2y$10$fjB53X8yhVo6X22JS1PmJetpzCO36Q/LSBjcEwJxHX6PSUKUIVd6G', 'Registration Chair', 'University of Constantine 2', NULL),
(4, 'KANNAS', 'Yacine', 'yacine@conference.dz', '$2y$10$fjB53X8yhVo6X22JS1PmJetpzCO36Q/LSBjcEwJxHX6PSUKUIVd6G', 'Program Chair', 'University of Constantine 2', NULL);

INSERT INTO conference_info VALUES (
    1,
    'International Conference on Cybersecurity',
    'Securing the digital world',
    'A three-day conference with talks and workshops about cybersecurity and cryptography.',
    'Digital systems are everywhere and attacks are growing. This conference brings together students, researchers and professionals to share knowledge.',
    'Share recent research in cybersecurity. Connect students with professionals. Offer practical workshops.',
    'Students, researchers, teachers and IT professionals.',
    'Network security, Cryptography, Artificial intelligence and security, Digital forensics',
    '2027-04-20 08:30:00',
    '2027-04-22 17:00:00',
    'University of Constantine 2 - Abdelhamid MEHRI',
    'Nouvelle Ville Ali Mendjeli, Constantine, Algeria',
    '36.2476',
    '6.5697',
    4,
    'contact@conference.dz',
    '+213 31 00 00 00',
    'https://facebook.com',
    'https://linkedin.com',
    'https://instagram.com'
);

INSERT INTO intervenants (id, nom, photo, biographie, sujet) VALUES
(1, 'Dr. Ryma GUEFROUCHI', '', 'Professor of computer science, works on cryptography.', 'Post-quantum cryptography'),
(2, 'Dr. Mohamed SANDELI', '', 'Head of a security operations center.', 'Detecting attacks in real time'),
(3, 'Dr. Soumia MENASRIA', '', 'AI research engineer.', 'Security of machine learning models'),
(4, 'Dr. Wissam BOUARROUDJ', '', 'Digital forensics expert.', 'Digital forensics');

INSERT INTO programme (id, titre, intervenant, salle, jour, heure_debut, heure_fin) VALUES
(1, 'Opening ceremony', 'Dr. Wissam BOUARROUDJ', 'Amphi 4', '2027-04-20', '08:30:00', '09:30:00'),
(2, 'Post-quantum cryptography', 'Dr. Wissam BOUARROUDJ', 'Amphi 4', '2027-04-20', '09:30:00', '10:30:00'),
(3, 'Detecting attacks in real time', 'Dr. Ryma GUEFROUCHI', 'IT Room', '2027-04-20', '11:00:00', '12:00:00'),
(4, 'Security of machine learning models', 'Dr. Ryma GUEFROUCHI', 'Amphi 4', '2027-04-21', '09:00:00', '10:00:00'),
(5, 'Workshop: network analysis', 'Dr. Mohamed SANDELI', 'IR Room', '2027-04-21', '14:00:00', '16:00:00'),
(6, 'Digital forensics', 'Dr. Soumia MENASRIA', 'Amphi 4', '2027-04-22', '09:00:00', '10:00:00'),
(7, 'Closing ceremony', 'Dr. Wissam BOUARROUDJ', 'Amphi 4', '2027-04-22', '15:00:00', '16:00:00');

INSERT INTO inscriptions (id, nom, prenom, email, telephone, organisation, categorie, sessions, attestation, statut, date_inscription) VALUES
(1, 'BENAMAR', 'Sara', 'sara@example.com', '0550123456', 'University of Constantine 2', 'Student', 'Post-quantum cryptography, Digital forensics', NULL, 'Refused', '2026-12-04 20:13:11'),
(2, 'ZIANI', 'Mehdi', 'mehdi@example.com', '0661234567', 'Djezzy', 'Professional', 'Detecting attacks in real time', NULL, 'Confirmed', '2026-12-04 20:13:11'),
(3, 'LAKEHAL', 'Nadia', 'nadia@example.com', '0770345678', 'University of Constantine 1', 'Academic', 'Security of machine learning models', NULL, 'Confirmed', '2026-12-04 20:13:11'),
(6, 'Ahmed', 'Ahmed', 'ahmed@gmail.com', '0600000000', 'Univeristy', 'Student', 'Opening ceremony, Post-quantum cryptography, Detecting attacks in real time, Workshop: network analysis, Digital forensics', 'uploads/attestations/1797168975_7370.pdf', 'Pending', '2026-12-13 14:36:15'),
(7, 'rahal', 'khalil', 'khalilkk@gmail.com', '0000000000', 'NTIC', 'Student', 'Opening ceremony, Detecting attacks in real time, Digital forensics', 'uploads/attestations/1797169723_1865.jpg', 'Confirmed', '2026-12-13 14:48:44');

INSERT INTO messages_contact (id, nom, email, objet, message, date_envoi) VALUES
(2, 'hjg,jhg', 'jj@jff.rk', 'hhjh', 'gjjhgj,b,jhjhjh', '2026-12-13 14:47:20');