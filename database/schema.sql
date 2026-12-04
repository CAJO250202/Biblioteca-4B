DROP DATABASE IF EXISTS biblioteca_db;
CREATE DATABASE biblioteca_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE biblioteca_db;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    phone VARCHAR(25) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(50) NOT NULL DEFAULT 'Bibliotecario',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE authors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    nationality VARCHAR(80) NOT NULL,
    birth_year INT NOT NULL,
    biography TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(80) NOT NULL UNIQUE,
    aisle VARCHAR(40) NOT NULL,
    description TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE books (
    id INT AUTO_INCREMENT PRIMARY KEY,
    isbn VARCHAR(30) NOT NULL UNIQUE,
    title VARCHAR(180) NOT NULL,
    author VARCHAR(140) NOT NULL,
    category VARCHAR(80) NOT NULL,
    year INT NOT NULL,
    stock INT NOT NULL DEFAULT 1,
    description TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE loans (
    id INT AUTO_INCREMENT PRIMARY KEY,
    book_id INT NOT NULL,
    borrower_name VARCHAR(140) NOT NULL,
    borrower_email VARCHAR(120) NOT NULL,
    loan_date DATE NOT NULL,
    return_date DATE NOT NULL,
    status ENUM('Activo', 'Devuelto', 'Vencido') NOT NULL DEFAULT 'Activo',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_loans_book FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE fines (
    id INT AUTO_INCREMENT PRIMARY KEY,
    loan_id INT NOT NULL,
    amount DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
    reason VARCHAR(180) NOT NULL,
    status ENUM('Pendiente', 'Pagada') NOT NULL DEFAULT 'Pendiente',
    issued_date DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_fines_loan FOREIGN KEY (loan_id) REFERENCES loans(id) ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT INTO users (name, phone, email, password, role) VALUES
('Josue German Chavez Arreola', '7771000001', 'josue@biblioteca.local', '$2b$12$u8zTROwSU1YKX6A27.PHueBZs5PLVPTe/EvnqDL3syoF5xU2FvrAa', 'Administrador'),
('Emiliano Nova Bahena', '7771000002', 'emiliano@biblioteca.local', '$2b$12$u8zTROwSU1YKX6A27.PHueBZs5PLVPTe/EvnqDL3syoF5xU2FvrAa', 'Bibliotecario'),
('Victoria Villatoro Trinidad', '7771000003', 'victoria@biblioteca.local', '$2b$12$u8zTROwSU1YKX6A27.PHueBZs5PLVPTe/EvnqDL3syoF5xU2FvrAa', 'Bibliotecario');

INSERT INTO authors (name, nationality, birth_year, biography) VALUES
('Dante Alighieri', 'Italiana', 1265, 'Poeta y escritor italiano, autor de la Divina Comedia, obra fundamental de la literatura universal.'),
('J. R. R. Tolkien', 'Británica', 1892, 'Escritor, poeta y filólogo británico, reconocido mundialmente por El Hobbit y El Señor de los Anillos.'),
('Stephen King', 'Estadounidense', 1947, 'Escritor estadounidense de novelas de terror, ficción sobrenatural, misterio y suspenso.');

INSERT INTO categories (name, aisle, description) VALUES
('Literatura Clásica', 'Pasillo A-1', 'Obras clásicas de la literatura universal de distintas épocas y corrientes.'),
('Fantasía', 'Pasillo B-2', 'Novelas y sagas de mundos imaginarios, magia y aventura épica.'),
('Matemáticas', 'Pasillo C-1', 'Textos académicos, álgebra, cálculo y referencia científica.'),
('Terror', 'Pasillo B-4', 'Narrativa de horror psicológico, suspenso y ficción sobrenatural.');

INSERT INTO books (isbn, title, author, category, year, stock, description) VALUES
('978-8437609003', 'Divina Comedia', 'Dante Alighieri', 'Literatura Clásica', 1472, 3, 'Poema épico que narra el viaje de Dante a través del Infierno, el Purgatorio y el Paraíso.'),
('978-8445000663', 'El Señor de los Anillos', 'J. R. R. Tolkien', 'Fantasía', 1954, 4, 'Novela de fantasía épica sobre la misión para destruir el Anillo Único en la Tierra Media.'),
('978-6075502090', 'Álgebra de Baldor', 'Aurelio Baldor', 'Matemáticas', 1941, 6, 'Texto clásico de enseñanza de álgebra elemental con teoría, ejemplos y ejercicios resueltos.'),
('978-8497592208', 'El Resplandor', 'Stephen King', 'Terror', 1977, 2, 'Novela de terror psicológico ambientada en el aislado Hotel Overlook.'),
('978-8428540209', 'La Biblia', 'Varios autores', 'Religión e Historia', 1455, 5, 'Compilación de libros sagrados del Antiguo y Nuevo Testamento.');

INSERT INTO loans (book_id, borrower_name, borrower_email, loan_date, return_date, status) VALUES
(1, 'Josue German Chavez Arreola', 'josue@biblioteca.local', CURDATE(), DATE_ADD(CURDATE(), INTERVAL 7 DAY), 'Activo'),
(2, 'Emiliano Nova Bahena', 'emiliano@biblioteca.local', DATE_SUB(CURDATE(), INTERVAL 5 DAY), DATE_ADD(CURDATE(), INTERVAL 2 DAY), 'Activo'),
(3, 'Victoria Villatoro Trinidad', 'victoria@biblioteca.local', DATE_SUB(CURDATE(), INTERVAL 10 DAY), DATE_SUB(CURDATE(), INTERVAL 3 DAY), 'Devuelto');

INSERT INTO fines (loan_id, amount, reason, status, issued_date) VALUES
(2, 50.00, 'Retraso de 2 días en la entrega del ejemplar', 'Pendiente', CURDATE()),
(3, 30.00, 'Entrega tardía liquidada en mostrador', 'Pagada', DATE_SUB(CURDATE(), INTERVAL 2 DAY));
