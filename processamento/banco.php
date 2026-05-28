CREATE DATABASE IF NOT EXISTS clinica_renascer;
USE clinica_renascer;

-- Tabela de Usuários (para Login e Recuperar Senha)
CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    senha VARCHAR(100) NOT NULL
);

-- Tabela Pacientes
CREATE TABLE pacientes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    sobrenome VARCHAR(100) NOT NULL,
    cpf VARCHAR(14) NOT NULL UNIQUE,
    nascimento DATE NOT NULL,
    telefone VARCHAR(20) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    senha VARCHAR(100) NOT NULL
);

-- Tabela Funcionários
CREATE TABLE funcionarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    sobrenome VARCHAR(100) NOT NULL,
    cpf VARCHAR(14) NOT NULL UNIQUE,
    nascimento DATE NOT NULL,
    telefone VARCHAR(20) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    salario DECIMAL(10,2) NOT NULL
);

-- Tabela Profissionais
CREATE TABLE profissionais (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    sobrenome VARCHAR(100) NOT NULL,
    cpf VARCHAR(14) NOT NULL UNIQUE,
    nascimento DATE NOT NULL,
    telefone VARCHAR(20) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    registro VARCHAR(50) NOT NULL,
    especialidade VARCHAR(100) NOT NULL
);

-- Tabela Atendimentos (com chaves estrangeiras)
CREATE TABLE atendimentos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_paciente INT NOT NULL,
    id_profissional INT NOT NULL,
    data_atendimento DATETIME NOT NULL,
    descricao TEXT NOT NULL,
    FOREIGN KEY (id_paciente) REFERENCES pacientes(id) ON DELETE RESTRICT ON UPDATE CASCADE,
    FOREIGN KEY (id_profissional) REFERENCES profissionais(id) ON DELETE RESTRICT ON UPDATE CASCADE
);

-- Inserir usuário padrão para teste
INSERT INTO usuarios (nome, email, senha) VALUES 
('Administrador', 'admin@clinica.com', '123456');