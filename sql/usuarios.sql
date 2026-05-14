-- ================================================
-- Script para criação do banco e tabela de usuários
-- Execute este arquivo antes de usar o sistema
-- ================================================

-- Cria o banco de dados (se não existir)
CREATE DATABASE IF NOT EXISTS crud_usuarios
    CHARACTER SET utf8
    COLLATE utf8_general_ci;

-- Seleciona o banco
USE crud_usuarios;

-- Cria a tabela de usuários
CREATE TABLE IF NOT EXISTS usuarios (
    id         INT          AUTO_INCREMENT PRIMARY KEY,  -- Chave primária
    nome       VARCHAR(100) NOT NULL,                    -- Nome completo
    email      VARCHAR(150) NOT NULL UNIQUE,             -- E-mail único
    senha      VARCHAR(255) NOT NULL,                    -- Senha criptografada
    tipo       ENUM('usuario', 'admin') NOT NULL DEFAULT 'usuario', -- Perfil de acesso
    criado_em  TIMESTAMP DEFAULT CURRENT_TIMESTAMP       -- Data de cadastro
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- ================================================
-- Dados de exemplo (opcional)
-- Senha dos exemplos: 123456
-- ================================================
-- INSERT INTO usuarios (nome, email, senha, tipo) VALUES
-- ('Admin do Sistema', 'admin@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
-- ('Usuário Teste',    'user@email.com',  '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'usuario');
