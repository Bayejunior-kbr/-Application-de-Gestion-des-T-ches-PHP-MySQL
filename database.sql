---SQL
-- Database schema for user management and tasks
CREATE Database IF NOT EXISTS php_l2gl;

CREATE TABLE user (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100),
    email VARCHAR(100) UNIQUE,
    password VARCHAR(255),
    role ENUM('admin','user') DEFAULT 'user'
);
CREATE TABLE tasks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    titre VARCHAR(255),
    description TEXT,
    statut ENUM('en_cours','termine') DEFAULT 'en_cours',
    FOREIGN KEY (user_id) REFERENCES user(id)
);
