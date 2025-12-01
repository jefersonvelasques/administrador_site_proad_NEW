-- Script SQL para criação do banco de dados e tabelas
-- Execute este script no MariaDB na porta 3308

-- Criar banco de dados
CREATE DATABASE IF NOT EXISTS projeto_novo CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Usar o banco de dados
USE projeto_novo;

-- Criar tabela de usuários
CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,
    nome VARCHAR(255) NOT NULL,
    ativo TINYINT(1) DEFAULT 1,
    data_criacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    data_atualizacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Inserir usuário padrão
INSERT INTO usuarios (email, senha, nome) VALUES 
('dircc@ifms.edu.br', '123', 'Administrador');

-- Criar tabela para TED RECEBIDOS (estrutura básica)
CREATE TABLE IF NOT EXISTS ted_recebidos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    numero_ted VARCHAR(50) NOT NULL,
    data_recebimento DATE NOT NULL,
    valor DECIMAL(15,2) NOT NULL,
    remetente VARCHAR(255) NOT NULL,
    descricao TEXT,
    status ENUM('pendente', 'processado', 'rejeitado') DEFAULT 'pendente',
    data_criacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Criar tabela para TED CONCEDIDOS (estrutura básica)
CREATE TABLE IF NOT EXISTS ted_concedidos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    numero_ted VARCHAR(50) NOT NULL,
    data_concessao DATE NOT NULL,
    valor DECIMAL(15,2) NOT NULL,
    destinatario VARCHAR(255) NOT NULL,
    descricao TEXT,
    status ENUM('pendente', 'processado', 'rejeitado') DEFAULT 'pendente',
    data_criacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Criar tabela principal TEDs (estrutura completa)
CREATE TABLE IF NOT EXISTS teds (
    id INT AUTO_INCREMENT PRIMARY KEY,
    numero_termo VARCHAR(50) NOT NULL,
    numero_siafi VARCHAR(50),
    concedente VARCHAR(255) NOT NULL,
    titulo_objeto_despesa TEXT NOT NULL,
    situacao_documento VARCHAR(50) NOT NULL,
    coordenacao VARCHAR(255),
    tipo_aplicacao VARCHAR(50),
    executante_ifms VARCHAR(255) NOT NULL,
    vigencia_inicial DATE NOT NULL,
    vigencia_final DATE NOT NULL,
    valor_firmado DECIMAL(15,2) NOT NULL,
    valor_executado DECIMAL(15,2) DEFAULT 0.00,
    processo_suap VARCHAR(50),
    link_processo_suap TEXT,
    fiscal_ted VARCHAR(255),
    fiscal_ted_suplente VARCHAR(255),
    portaria_fiscal VARCHAR(255),
    data_rco DATE,
    link_drive_rco TEXT,
    plano_trabalho_aprovado VARCHAR(255),
    termo_aprovado VARCHAR(255),
    data_criacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    data_atualizacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);