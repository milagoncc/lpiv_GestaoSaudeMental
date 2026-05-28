<?php
function conectarBD() {
    $host = "localhost";
    $db   = "clinica_renascer";
    $user = "root";
    $pass = "";

    try {
        $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $pdo;
    } catch (PDOException $e) {
        die("Erro de conexão: " . $e->getMessage());
    }
}

// --------------------------
//  PACIENTE
// --------------------------
function cadastrarPaciente($dados) {
    $pdo = conectarBD();
    $sql = "INSERT INTO pacientes (nome, sobrenome, cpf, nascimento, telefone, email, senha) 
            VALUES (:nome, :sobrenome, :cpf, :nascimento, :telefone, :email, :senha)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($dados);
}

function listarPacientes() {
    $pdo = conectarBD();
    $stmt = $pdo->query("SELECT * FROM pacientes ORDER BY nome");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function atualizarPaciente($dados) {
    $pdo = conectarBD();
    $sql = "UPDATE pacientes 
            SET nome=:nome, sobrenome=:sobrenome, cpf=:cpf, nascimento=:nascimento, telefone=:telefone, email=:email, senha=:senha 
            WHERE id=:id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($dados);
}

// ✅ Função de exclusão original, apenas com tratamento de erro
function excluirPaciente($id) {
    $pdo = conectarBD();
    try {
        $stmt = $pdo->prepare("DELETE FROM pacientes WHERE id = :id");
        $stmt->bindParam(":id", $id);
        $stmt->execute();
        return true;
    } catch (PDOException $e) {
        // Se der erro de chave estrangeira, retorna falso
        return false;
    }
}

// --------------------------
//  FUNCIONÁRIO
// --------------------------
function cadastrarFuncionario($dados) {
    $pdo = conectarBD();
    $sql = "INSERT INTO funcionarios (nome, sobrenome, cpf, nascimento, telefone, email, salario) 
            VALUES (:nome, :sobrenome, :cpf, :nascimento, :telefone, :email, :salario)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($dados);
}

function listarFuncionarios() {
    $pdo = conectarBD();
    $stmt = $pdo->query("SELECT * FROM funcionarios ORDER BY nome");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function atualizarFuncionario($dados) {
    $pdo = conectarBD();
    $sql = "UPDATE funcionarios 
            SET nome=:nome, sobrenome=:sobrenome, cpf=:cpf, nascimento=:nascimento, telefone=:telefone, email=:email, salario=:salario 
            WHERE id=:id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($dados);
}

function excluirFuncionario($id) {
    $pdo = conectarBD();
    try {
        $stmt = $pdo->prepare("DELETE FROM funcionarios WHERE id = :id");
        $stmt->bindParam(":id", $id);
        $stmt->execute();
        return true;
    } catch (PDOException $e) {
        return false;
    }
}

// --------------------------
//  PROFISSIONAL
// --------------------------
function cadastrarProfissional($dados) {
    $pdo = conectarBD();
    $sql = "INSERT INTO profissionais (nome, sobrenome, cpf, nascimento, telefone, email, registro, especialidade) 
            VALUES (:nome, :sobrenome, :cpf, :nascimento, :telefone, :email, :registro, :especialidade)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($dados);
}

function listarProfissionais() {
    $pdo = conectarBD();
    $stmt = $pdo->query("SELECT * FROM profissionais ORDER BY nome");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function atualizarProfissional($dados) {
    $pdo = conectarBD();
    $sql = "UPDATE profissionais 
            SET nome=:nome, sobrenome=:sobrenome, cpf=:cpf, nascimento=:nascimento, telefone=:telefone, email=:email, registro=:registro, especialidade=:especialidade 
            WHERE id=:id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($dados);
}

function excluirProfissional($id) {
    $pdo = conectarBD();
    try {
        $stmt = $pdo->prepare("DELETE FROM profissionais WHERE id = :id");
        $stmt->bindParam(":id", $id);
        $stmt->execute();
        return true;
    } catch (PDOException $e) {
        return false;
    }
}

// --------------------------
// ATENDIMENTO
// --------------------------
function cadastrarAtendimento($dados) {
    $pdo = conectarBD();
    $sql = "INSERT INTO atendimentos (id_paciente, id_profissional, data_atendimento, descricao) 
            VALUES (:id_paciente, :id_profissional, :data_atendimento, :descricao)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($dados);
}

function listarAtendimentos() {
    $pdo = conectarBD();
    $stmt = $pdo->query("SELECT a.*, DATE_FORMAT(a.data_atendimento, '%Y-%m-%d %H:%i') AS data_completa, p.nome AS paciente_nome, pr.nome AS profissional_nome 
                          FROM atendimentos a
                          JOIN pacientes p ON a.id_paciente = p.id
                          JOIN profissionais pr ON a.id_profissional = pr.id
                          ORDER BY a.data_atendimento DESC");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function atualizarAtendimento($dados) {
    $pdo = conectarBD();
    $sql = "UPDATE atendimentos 
            SET id_paciente=:id_paciente, id_profissional=:id_profissional, data_atendimento=:data_atendimento, descricao=:descricao 
            WHERE id=:id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($dados);
}

function excluirAtendimento($id) {
    $pdo = conectarBD();
    try {
        $stmt = $pdo->prepare("DELETE FROM atendimentos WHERE id = :id");
        $stmt->bindParam(":id", $id);
        $stmt->execute();
        return true;
    } catch (PDOException $e) {
        return false;
    }
}

// NOVAS FUNÇÕES PARA PEGAR NOMES E IDs PARA OS SELECTS
function listarPacientesSelect() {
    $pdo = conectarBD();
    $stmt = $pdo->query("SELECT id, nome, sobrenome FROM pacientes ORDER BY nome");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function listarProfissionaisSelect() {
    $pdo = conectarBD();
    $stmt = $pdo->query("SELECT id, nome, sobrenome FROM profissionais ORDER BY nome");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// LOGIN E RECUPERAR SENHA
function buscarUsuarioPorEmail($email) {
    $pdo = conectarBD();
    $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE email = :email");
    $stmt->bindParam(":email", $email);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function atualizarSenhaUsuario($email, $novaSenha) {
    $pdo = conectarBD();
    $stmt = $pdo->prepare("UPDATE usuarios SET senha = :senha WHERE email = :email");
    $stmt->bindParam(":senha", $novaSenha);
    $stmt->bindParam(":email", $email);
    return $stmt->execute();
}
?>