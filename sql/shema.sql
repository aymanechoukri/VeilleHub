SHOW DATABASES;
CREATE DATABASE veille_hub;
USE veille_hub;
SHOW TABLES;
CREATE TABLE formateurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL
);
CREATE TABLE sujets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(100) NOT NULL,
    categorie ENUM('front', 'back', 'bdd', 'outils', 'soft_skills') NOT NULL,
    difficulte TINYINT CHECK (difficulte IN (1, 2, 3)),
    description TEXT,
    date_de_creation DATE DEFAULT (CURRENT_DATE),
    formateur_id INT NOT NULL,
    FOREIGN KEY (formateur_id)
    REFERENCES formateurs(id)
    ON DELETE CASCADE
);

CREATE TABLE apprenants (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    classe VARCHAR(50) NOT NULL DEFAULT 'A1'
);
CREATE TABLE presentations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    apprenant_id INT NOT NULL,
    sujet_id INT NOT NULL,
    date_presentation DATE DEFAULT(CURRENT_DATE),
    note DECIMAL(4,2) CHECK (note >= 0 AND note <= 20),
    feedback TEXT,
    UNIQUE (apprenant_id, sujet_id),
    FOREIGN KEY (apprenant_id) REFERENCES apprenants(id) ON DELETE CASCADE,
    FOREIGN KEY (sujet_id) REFERENCES sujets(id) ON DELETE CASCADE
);