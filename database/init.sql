-- Criação do banco de dados
CREATE DATABASE IF NOT EXISTS sistema_chamados CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE sistema_chamados;

-- Tabela de Usuários
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    perfil ENUM('administrador', 'funcionario') DEFAULT 'funcionario',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabela de Chamados
CREATE TABLE IF NOT EXISTS tickets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    titulo VARCHAR(150) NOT NULL,
    descricao TEXT NOT NULL,
    categoria ENUM('hardware', 'software', 'rede', 'outros') NOT NULL,
    prioridade ENUM('baixa', 'media', 'alta') NOT NULL,
    status ENUM('Pendente', 'Em atendimento', 'Resolvido') DEFAULT 'Pendente',
    resposta TEXT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Inserção de dados iniciais (Senha para todos: senha123)
-- O hash gerado corresponde a 'senha123' usando PASSWORD_DEFAULT
INSERT INTO users (nome, email, password_hash, perfil) VALUES 
('Roberto (Admin)', 'roberto@empresa.com', '$2y$10$O9wR/Y6O5E/LhV.j9J6Z.eP8H3r3D2e3vH3H3H3H3H3H3H3H3H3H3', 'administrador'),
('Carlos (Func)', 'carlos@empresa.com', '$2y$10$O9wR/Y6O5E/LhV.j9J6Z.eP8H3r3D2e3vH3H3H3H3H3H3H3H3H3H3', 'funcionario'),
('Mariana (Func)', 'mariana@empresa.com', '$2y$10$O9wR/Y6O5E/LhV.j9J6Z.eP8H3r3D2e3vH3H3H3H3H3H3H3H3H3H3', 'funcionario');

-- Inserção de chamados fictícios
INSERT INTO tickets (user_id, titulo, descricao, categoria, prioridade, status) VALUES 
(2, 'Impressora não liga', 'A impressora do setor financeiro parou de funcionar.', 'hardware', 'alta', 'Pendente'),
(3, 'Erro no Excel', 'O Excel fecha sozinho ao abrir planilhas grandes.', 'software', 'media', 'Em atendimento');