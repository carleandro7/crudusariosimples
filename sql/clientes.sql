-- ================================================
-- clientes.sql - Criação da tabela de clientes
-- Execute após o arquivo usuarios.sql
-- ================================================

USE crud_usuarios;

-- Cria a tabela de clientes
CREATE TABLE IF NOT EXISTS clientes (
    id        INT          AUTO_INCREMENT PRIMARY KEY,  -- Chave primária
    nome      VARCHAR(100) NOT NULL,                    -- Nome completo
    cpf       VARCHAR(14)  NOT NULL UNIQUE,             -- CPF (ex: 123.456.789-01)
    telefone  VARCHAR(20)  NOT NULL,                    -- Telefone/celular
    endereco  VARCHAR(255) NOT NULL,                    -- Endereço completo
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP       -- Data de cadastro
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- ================================================
-- Dados de exemplo (opcional)
-- ================================================
-- INSERT INTO clientes (nome, cpf, telefone, endereco) VALUES
-- ('João da Silva',    '123.456.789-01', '(11) 91234-5678', 'Rua das Flores, 100 - São Paulo/SP'),
-- ('Maria Oliveira',  '987.654.321-00', '(21) 99876-5432', 'Av. Brasil, 500 - Rio de Janeiro/RJ');
