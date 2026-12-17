
SET NAMES utf8mb4;

CREATE DATABASE IF NOT EXISTS banco_oficina
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE banco_oficina;

-- Excluir as tabelas antigas, se existirem.
DROP TABLE IF EXISTS servicos;
DROP TABLE IF EXISTS usuarios;

-- Criar tabela de usuários.
CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    login VARCHAR(50) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,
    ativo TINYINT(1) NOT NULL DEFAULT 1
);

-- Criar tabela de serviços.
CREATE TABLE servicos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    preco DECIMAL(10,2) NOT NULL,
    categoria VARCHAR(100) NOT NULL,
    ativo TINYINT(1) NOT NULL DEFAULT 1,
    data_cadastro DATE NOT NULL
);

-- Inserir usuário administrador.
INSERT INTO usuarios (nome, login, senha, ativo)
VALUES (
    'Administrador',
    'admin',
    '$2y$12$IRYbK8j4R0DLECF/lDsyxeqx6RaE90QMlxWxqb5b7gboxZMqTtNQ2',
    1
);

-- Inserir três serviços de exemplo.
INSERT INTO servicos
(nome, preco, categoria, ativo, data_cadastro)
VALUES
('Troca de óleo', 150.00, 'Mecânica Geral', 1, '2026-12-02'),
('Alinhamento', 90.00, 'Suspensão', 1, '2026-12-02'),
('Revisão elétrica', 200.00, 'Elétrica', 1, '2026-12-02');
