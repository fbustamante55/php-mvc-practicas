CREATE DATABASE IF NOT EXISTS phpmvc;
USE phpmvc;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- El usuario por defecto es admin@example.com
-- La contraseña por defecto es admin123
INSERT INTO users (name, email, password) VALUES
('Administrador', 'admin@example.com', '$2y$12$mFuKKue06HGdy1CvRdTo8eZ9kuChRKkZvF/IKenHjZnlkRNxuU1Wm');
