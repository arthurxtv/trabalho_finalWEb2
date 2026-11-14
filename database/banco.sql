SET
    NAMES utf8mb4;

DROP DATABASE IF EXISTS banco;

CREATE DATABASE banco DEFAULT CHARACTER
SET
    utf8mb4 DEFAULT COLLATE utf8mb4_general_ci;

USE banco;

CREATE TABLE
    `usuarios` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `nome` VARCHAR(255) NOT NULL,
        `email` VARCHAR(255) NOT NULL UNIQUE,
        `senha` VARCHAR(255) NOT NULL,
        `tipo` ENUM ('admin', 'cliente') DEFAULT 'cliente'
    );

CREATE TABLE
    `itens` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `atividade` VARCHAR(255),
        `modalidade` VARCHAR(255) NOT NULL,
        `vagas` INT,
        `preco` DECIMAL(10, 2)
    );

CREATE TABLE
    `solicitacoes` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `usuario_id` INT NOT NULL,
        `item_id` INT NOT NULL,
        `quantidade` INT NOT NULL,
        `data_solicitacao` DATETIME DEFAULT CURRENT_TIMESTAMP,
        status ENUM ('Pendente', 'Aprovada', 'Cancelada') DEFAULT 'Pendente',
        FOREIGN KEY (usuario_id) REFERENCES usuarios (id),
        FOREIGN KEY (item_id) REFERENCES itens (id)
    );

INSERT INTO
    `usuarios` (`id`, `nome`, `email`, `senha`, `tipo`)
VALUES
    (
        1,
        'Ana Souza',
        'ana@teste.com',
        '$2y$12$ufHBTIkhALEKLcNYYQSVa.0zqGnk3JycriUDbOB7PjFmd6YKTIGFO',
        'cliente'
    ),
    (
        2,
        'Bruno Lima',
        'bruno@teste.com',
        '$2y$12$/tTRhBWYOLh8ODzZven5VOU8Pf.z6HV2Zb3WQRjSI.MwC30fEV66a',
        'cliente'
    ),
    (
        3,
        'Rafael Lima',
        'rafael@gmail.com',
        '$2y$10$JmlC0KqYP3oXYeH5cfzlDuYItASQsASXESedQFfCsbiZKMpjfXCra',
        'admin'
    );

INSERT INTO
    `itens` (`id`, `atividade`, `modalidade`, `vagas`, `preco`)
VALUES
    (1, 'Natação', 'Individual', 10, 80.00),
    (2, 'Musculação', 'Coletiva', 20, 100.00),
    (3, 'Pilates', 'Coletiva', 15, 120.00);