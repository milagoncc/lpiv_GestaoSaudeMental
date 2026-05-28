<?php
require_once "../processamento/funcoesBD.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $dados = [
        "nome"         => $_POST["nome"],
        "sobrenome"    => $_POST["sobrenome"],
        "cpf"          => $_POST["cpf"],
        "nascimento"   => $_POST["nascimento"],
        "telefone"     => $_POST["telefone"],
        "email"        => $_POST["email"],
        "registro"     => $_POST["registro"],
        "especialidade"=> $_POST["especialidade"]
    ];
    cadastrarProfissional($dados);
    header("Location: verProfissional.php?sucesso=cadastrado");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href='http://fonts.googleapis.com/css?family=Roboto' rel='stylesheet' type='text/css'>
    <link rel="stylesheet" type="text/css" href="../css/style.css">
    <link rel="icon" href="../img/logo_menor.png" type="image/png">
    <title>Clínica Renascer - Cadastro Profissional</title>
</head>
<body>

    <header class="py-3 shadow">
        <div class="container d-flex justify-content-between align-items-center">
            <div id="cabecalho-logo" class="d-flex align-items-center gap-3">
                <img src="../img/logo_menor.png" alt="Logo Clínica Renascer" height="50">
                <h1 class="text-white h4 mb-0">Cadastro Profissional</h1>
            </div>
            <div id="cabecalho-logout">
                <a href="home.php" class="text-white text-decoration-none fw-bold">Início</a>
            </div>
        </div>
    </header>

    <nav class="menu-horizontal">
        <div class="container">
            <ul class="nav">
                <li class="nav-item"><a class="nav-link" href="home.php">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="cadastroPaciente.php">Cad. Paciente</a></li>
                <li class="nav-item"><a class="nav-link" href="cadastroFuncionario.php">Cad. Funcionário</a></li>
                <li class="nav-item"><a class="nav-link active" href="cadastroProfissional.php">Cad. Profissional</a></li>
                <li class="nav-item"><a class="nav-link" href="cadastroAtendimento.php">Cad. Atendimento</a></li>
                <li class="nav-item"><a class="nav-link" href="verPaciente.php">Ver Pacientes</a></li>
                <li class="nav-item"><a class="nav-link" href="verFuncionario.php">Ver Funcionários</a></li>
                <li class="nav-item"><a class="nav-link" href="verProfissional.php">Ver Profissionais</a></li>
                <li class="nav-item"><a class="nav-link" href="verAtendimento.php">Ver Atendimentos</a></li>
            </ul>
        </div>
    </nav>

    <section class="conteudo-cadastro py-5">
        <div class="container">
            <div class="card shadow mx-auto" style="max-width: 800px;">
                <div class="card-body">
                    <h2 class="card-title text-center text-primary mb-4">Dados do Profissional</h2>

                    <?php if (isset($_GET['sucesso']) && $_GET['sucesso'] === 'atualizado'): ?>
                        <div class="alert alert-success text-center">✅ Dados atualizados com sucesso!</div>
                    <?php endif; ?>

                    <form action="" method="POST">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Nome:</label>
                                <input type="text" name="nome" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Sobrenome:</label>
                                <input type="text" name="sobrenome" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">CPF:</label>
                                <input type="text" name="cpf" class="form-control" placeholder="000.000.000-00" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Data de Nascimento:</label>
                                <input type="date" name="nascimento" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Telefone:</label>
                                <input type="text" name="telefone" class="form-control" placeholder="(00) 00000-0000" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">E-mail:</label>
                                <input type="email" name="email" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Registro Profissional:</label>
                                <input type="text" name="registro" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Especialidade:</label>
                                <input type="text" name="especialidade" class="form-control" required>
                            </div>
                            <div class="col-12">
                                <button type="submit" id="botao" class="btn btn-primary w-100 py-2">Cadastrar</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <footer class="bg-light py-4 border-top">
        <div class="container text-center">
            <img src="../img/footer-login.png" alt="Rodapé" class="mb-3 rodape-imagem">
            <hr>
            <p class="mb-0">© 2026 Clínica Renascer - Trabalho Prático 2 - Fatec Presidente Prudente</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>