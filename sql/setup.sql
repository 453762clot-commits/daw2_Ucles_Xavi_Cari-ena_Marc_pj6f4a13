-- Creació de la base de dades
CREATE DATABASE IF NOT EXISTS Empresa;
USE Empresa;

-- Taula de Treballadors (Demanat ID de 4 dígits)
CREATE TABLE IF NOT EXISTS Treballadors (
    id_numeric INT(4) UNSIGNED ZEROFILL PRIMARY KEY,
    nom_usuari VARCHAR(50) NOT NULL UNIQUE, -- Augmentat per permetre més llibertat
    contrasenya VARCHAR(255) NOT NULL,
    tipus ENUM('treballador', 'administrador', 'client') NOT NULL,
    nom_cognoms VARCHAR(100) NOT NULL,
    adreca_fisica VARCHAR(255) NOT NULL,
    correu_electronic VARCHAR(100) NOT NULL,
    telefon VARCHAR(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Taula de Productes (Demanat id de 6 dígits)
CREATE TABLE IF NOT EXISTS Productes (
    id_producte INT(6) UNSIGNED ZEROFILL PRIMARY KEY,
    nom_producte VARCHAR(100) NOT NULL,
    preu_producte DECIMAL(10, 2) NOT NULL,
    descripcio TEXT,
    imatge_url VARCHAR(255) DEFAULT '/img/default_food.jpg'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Taula de Comandes
CREATE TABLE IF NOT EXISTS Comandes (
    id_comanda INT AUTO_INCREMENT PRIMARY KEY,
    id_client INT(4) UNSIGNED ZEROFILL,
    data_comanda TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    estat ENUM('pendent', 'preparant', 'enviat', 'entregat') DEFAULT 'pendent',
    total DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (id_client) REFERENCES Treballadors(id_numeric) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Detalls de la Comanda
CREATE TABLE IF NOT EXISTS Detalls_Comandes (
    id_detall INT AUTO_INCREMENT PRIMARY KEY,
    id_comanda INT,
    id_producte INT(6) UNSIGNED ZEROFILL,
    quantitat INT NOT NULL,
    preu_unitari DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (id_comanda) REFERENCES Comandes(id_comanda) ON DELETE CASCADE,
    FOREIGN KEY (id_producte) REFERENCES Productes(id_producte)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Afegir un administrador per defecte
INSERT INTO Treballadors (id_numeric, nom_usuari, contrasenya, tipus, nom_cognoms, adreca_fisica, correu_electronic, telefon)
VALUES ('0001', 'admin1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'administrador', 'Admin Principal', 'Carrer de l\'Escola, 1', 'admin@empresa.com', '933000000')
ON DUPLICATE KEY UPDATE nom_usuari=nom_usuari;

-- Creació de l'usuari de l'aplicació
CREATE USER IF NOT EXISTS 'usuari_empresa'@'%' IDENTIFIED BY 'Empresa2026!';
GRANT SELECT, INSERT, UPDATE, DELETE ON Empresa.* TO 'usuari_empresa'@'%';
FLUSH PRIVILEGES;
