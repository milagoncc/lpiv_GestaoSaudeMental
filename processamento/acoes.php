<?php

session_start();
require_once "funcoesBD.php";

// LOGIN
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_GET['acao']) && $_GET['acao'] === 'login') {
    $email = $_POST['email'];
    $senha = $_POST['senha'];
    $usuario = buscarUsuarioPorEmail($email);
    
    if ($usuario && $usuario['senha'] === $senha) {
        $_SESSION['usuario'] = $usuario['nome'];
        header("Location: ../view/home.php");
    } else {
        header("Location: ../view/login.php?erro=1");
    }
    exit;
}

// RECUPERAR SENHA
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_GET['acao']) && $_GET['acao'] === 'recuperarSenha') {
    $email = $_POST['email'];
    $novaSenha = $_POST['novaSenha'];
    $usuario = buscarUsuarioPorEmail($email);
    
    if ($usuario) {
        atualizarSenhaUsuario($email, $novaSenha);
        header("Location: ../view/login.php?sucesso=1");
    } else {
        header("Location: ../view/recuperarSenha.php?erro=1");
    }
    exit;
}

// SAIR
if (isset($_GET['acao']) && $_GET['acao'] === 'sair') {
    session_destroy();
    header("Location: ../view/login.php");
    exit;
}

// ==============================================
// AÇÕES DE CADASTRO E ATUALIZAÇÃO
// ==============================================
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_GET['acao'])) {
    $acao = $_GET['acao'];

    // PACIENTE
    if ($acao === 'cadastrarPaciente') {
        $dados = [
            "nome" => $_POST["nome"], "sobrenome" => $_POST["sobrenome"], "cpf" => $_POST["cpf"],
            "nascimento" => $_POST["nascimento"], "telefone" => $_POST["telefone"],
            "email" => $_POST["email"], "senha" => $_POST["senha"]
        ];
        cadastrarPaciente($dados);
        header("Location: ../view/verPaciente.php?sucesso=cadastrado");
        exit;
    }
    if ($acao === 'atualizarPaciente') {
        $dados = [
            "id" => $_POST["id"], "nome" => $_POST["nome"], "sobrenome" => $_POST["sobrenome"], "cpf" => $_POST["cpf"],
            "nascimento" => $_POST["nascimento"], "telefone" => $_POST["telefone"],
            "email" => $_POST["email"], "senha" => $_POST["senha"]
        ];
        atualizarPaciente($dados);
        header("Location: ../view/verPaciente.php?sucesso=atualizado");
        exit;
    }

    // FUNCIONÁRIO
    if ($acao === 'cadastrarFuncionario') {
        $dados = [
            "nome" => $_POST["nome"], "sobrenome" => $_POST["sobrenome"], "cpf" => $_POST["cpf"],
            "nascimento" => $_POST["nascimento"], "telefone" => $_POST["telefone"],
            "email" => $_POST["email"], "salario" => $_POST["salario"]
        ];
        cadastrarFuncionario($dados);
        header("Location: ../view/verFuncionario.php?sucesso=cadastrado");
        exit;
    }
    if ($acao === 'atualizarFuncionario') {
        $dados = [
            "id" => $_POST["id"], "nome" => $_POST["nome"], "sobrenome" => $_POST["sobrenome"], "cpf" => $_POST["cpf"],
            "nascimento" => $_POST["nascimento"], "telefone" => $_POST["telefone"],
            "email" => $_POST["email"], "salario" => $_POST["salario"]
        ];
        atualizarFuncionario($dados);
        header("Location: ../view/verFuncionario.php?sucesso=atualizado");
        exit;
    }

    // PROFISSIONAL
    if ($acao === 'cadastrarProfissional') {
        $dados = [
            "nome" => $_POST["nome"], "sobrenome" => $_POST["sobrenome"], "cpf" => $_POST["cpf"],
            "nascimento" => $_POST["nascimento"], "telefone" => $_POST["telefone"],
            "email" => $_POST["email"], "registro" => $_POST["registro"], "especialidade" => $_POST["especialidade"]
        ];
        cadastrarProfissional($dados);
        header("Location: ../view/verProfissional.php?sucesso=cadastrado");
        exit;
    }
    if ($acao === 'atualizarProfissional') {
        $dados = [
            "id" => $_POST["id"], "nome" => $_POST["nome"], "sobrenome" => $_POST["sobrenome"], "cpf" => $_POST["cpf"],
            "nascimento" => $_POST["nascimento"], "telefone" => $_POST["telefone"],
            "email" => $_POST["email"], "registro" => $_POST["registro"], "especialidade" => $_POST["especialidade"]
        ];
        atualizarProfissional($dados);
        header("Location: ../view/verProfissional.php?sucesso=atualizado");
        exit;
    }

    // ATENDIMENTO
    if ($acao === 'cadastrarAtendimento') {
        $dados = [
            "id_paciente" => $_POST["id_paciente"], "id_profissional" => $_POST["id_profissional"],
            "data_atendimento" => $_POST["data_atendimento"], "descricao" => $_POST["descricao"]
        ];
        cadastrarAtendimento($dados);
        header("Location: ../view/verAtendimento.php?sucesso=cadastrado");
        exit;
    }
    if ($acao === 'atualizarAtendimento') {
        $dados = [
            "id" => $_POST["id"], "id_paciente" => $_POST["id_paciente"], "id_profissional" => $_POST["id_profissional"],
            "data_atendimento" => $_POST["data_atendimento"], "descricao" => $_POST["descricao"]
        ];
        atualizarAtendimento($dados);
        header("Location: ../view/verAtendimento.php?sucesso=atualizado");
        exit;
    }
}

// ==============================================
// AÇÕES DE EXCLUSÃO
// ==============================================
if (isset($_GET['excluir'])) {
    $tabela = $_GET['excluir'];
    $id = $_GET['id'];
    $ok = false;

    if ($tabela === 'pacientes') { 
        $ok = excluirPaciente($id); 
        $redir = "../view/verPaciente.php";
    }
    if ($tabela === 'funcionarios') { 
        $ok = excluirFuncionario($id); 
        $redir = "../view/verFuncionario.php";
    }
    if ($tabela === 'profissionais') { 
        $ok = excluirProfissional($id); 
        $redir = "../view/verProfissional.php";
    }
    if ($tabela === 'atendimentos') { 
        $ok = excluirAtendimento($id); 
        $redir = "../view/verAtendimento.php";
    }

    // Define mensagem de sucesso ou erro
    if ($ok) {
        header("Location: $redir?sucesso=excluido");
    } else {
        header("Location: $redir?erro=vinculado");
    }
    exit;
}
?>