# 🏥 Clínica Renascer - Sistema de Gestão em Saúde Mental

**Trabalho Prático 2 - Disciplina: Linguagem de Programação IV**
**Professor: Bruno**
**Instituição: FATEC Presidente Prudente**

---

## 📝 Descrição
Sistema web desenvolvido para gerenciar o cadastro de pacientes, funcionários, profissionais e atendimentos de uma clínica psicológica. Projeto desenvolvido utilizando PHP, MySQL, HTML, CSS, Bootstrap e seguindo todas as normas solicitadas no PDF do trabalho.

---

## 🛠️ Tecnologias Utilizadas
- **PHP** (Back-end e lógica do sistema)
- **MySQL** (Banco de dados relacional)
- **HTML5 / CSS3** (Marcação e estilo)
- **Bootstrap 5** (Interface responsiva)
- **JavaScript** (Interações simples)
- **Git / GitHub** (Controle de versão - Obrigatório)

---

## ✅ Requisitos Funcionais Implementados

### 🔐 Autenticação
- [x] Tela de Login com controle de Sessão (`$_SESSION`)
- [x] Tela de recuperação e alteração de senha
- [x] Controle de acesso (apenas usuários logados acessam o sistema)

### 📋 Módulos de Cadastro (4 Telas)
1. **Cadastro de Pacientes**
2. **Cadastro de Funcionários**
3. **Cadastro de Profissionais**
4. **Cadastro de Atendimentos**
   - *Funcionalidade especial:* Seleção de Paciente e Profissional por **NOME** (lista suspensa), ao invés de ID numérico.

### 👁️ Módulos de Visualização (4 Telas)
1. **Ver Pacientes** → Listagem completa, edição na própria linha, exclusão
2. **Ver Funcionários** → Listagem completa, edição na própria linha, exclusão
3. **Ver Profissionais** → Listagem completa, edição na própria linha, exclusão
4. **Ver Atendimentos** → Listagem com junção de dados, exibe **Data e Hora** corretamente, edição na própria linha.

### ⚠️ Regra de Negócio Implementada
- **Exclusão Restrita:** Não permite excluir Paciente ou Profissional que possua atendimento cadastrado no sistema.
- **Mensagens de Feedback:** Todas as ações possuem mensagem de sucesso ou erro clara para o usuário.
- **Edição Simplificada:** Formulário de edição fica escondido na mesma linha da tabela, **sem arquivos extras `editar*.php`**, conforme solicitado.

---

## 🗄️ Estrutura do Banco de Dados
Script disponível na pasta `bd/` ou abaixo:

```sql
CREATE DATABASE IF NOT EXISTS clinica_renascer;
USE clinica_renascer;

CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    senha VARCHAR(100) NOT NULL
);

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

CREATE TABLE atendimentos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_paciente INT NOT NULL,
    id_profissional INT NOT NULL,
    data_atendimento DATETIME NOT NULL,
    descricao TEXT NOT NULL,
    FOREIGN KEY (id_paciente) REFERENCES pacientes(id) ON DELETE RESTRICT ON UPDATE CASCADE,
    FOREIGN KEY (id_profissional) REFERENCES profissionais(id) ON DELETE RESTRICT ON UPDATE CASCADE
);

INSERT INTO usuarios (nome, email, senha) VALUES ('Administrador', 'admin@clinica.com', '123456');
