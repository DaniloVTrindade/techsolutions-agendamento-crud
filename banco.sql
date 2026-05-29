CREATE DATABASE IF NOT EXISTS empresa_agendamento CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE empresa_agendamento;

CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL
);

CREATE TABLE IF NOT EXISTS tarefas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(100) NOT NULL,
    descricao TEXT NOT NULL,
    data_tarefa DATE NOT NULL,
    status VARCHAR(50) NOT NULL
);

INSERT INTO usuarios (nome, email, senha)
SELECT 'Administrador', 'admin@techsolutions.com', '123456'
WHERE NOT EXISTS (
    SELECT 1 FROM usuarios WHERE email = 'admin@techsolutions.com'
);
