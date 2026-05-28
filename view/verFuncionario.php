<?php
require_once "../processamento/funcoesBD.php";
$listaFuncionarios = listarFuncionarios();
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href='http://fonts.googleapis.com/css?family=Roboto' rel='stylesheet' type='text/css'>
    <link rel="stylesheet" type="text/css" href="../css/style.css">
    <link rel="icon" href="../img/logo_menor.png" type="image/png">
    <title>Clínica Renascer - Ver Funcionários</title>
</head>
<body>

    <header class="py-3 shadow">
        <div class="container d-flex justify-content-between align-items-center">
            <div id="cabecalho-logo" class="d-flex align-items-center gap-3">
                <img src="../img/logo_menor.png" alt="Logo Clínica Renascer" height="50">
                <h1 class="text-white h4 mb-0">Ver Funcionários</h1>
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
                <li class="nav-item"><a class="nav-link active" href="cadastroFuncionario.php">Cad. Funcionário</a></li>
                <li class="nav-item"><a class="nav-link" href="cadastroProfissional.php">Cad. Profissional</a></li>
                <li class="nav-item"><a class="nav-link" href="cadastroAtendimento.php">Cad. Atendimento</a></li>
                <li class="nav-item"><a class="nav-link" href="verPaciente.php">Ver Pacientes</a></li>
                <li class="nav-item"><a class="nav-link active" href="verFuncionario.php">Ver Funcionários</a></li>
                <li class="nav-item"><a class="nav-link" href="verProfissional.php">Ver Profissionais</a></li>
                <li class="nav-item"><a class="nav-link" href="verAtendimento.php">Ver Atendimentos</a></li>
            </ul>
        </div>
    </nav>

    <section class="conteudo-cadastro py-5">
        <div class="container">
            <div class="card shadow">
                <div class="card-body">
                    <h2 class="card-title text-center text-primary mb-4">Funcionários Cadastrados</h2>

                    <!-- ✅ MENSAGENS -->
                    <?php if (isset($_GET['sucesso']) && $_GET['sucesso'] === 'cadastrado'): ?>
                        <div class="alert alert-success text-center">✅ Funcionário cadastrado com sucesso!</div>
                    <?php endif; ?>
                    <?php if (isset($_GET['sucesso']) && $_GET['sucesso'] === 'excluido'): ?>
                        <div class="alert alert-success text-center">✅ Funcionário excluído com sucesso!</div>
                    <?php endif; ?>
                    <?php if (isset($_GET['sucesso']) && $_GET['sucesso'] === 'atualizado'): ?>
                        <div class="alert alert-success text-center">✅ Funcionário atualizado com sucesso!</div>
                    <?php endif; ?>
                    
                    <!-- ❌ MENSAGEM DE ERRO -->
                    <?php if (isset($_GET['erro']) && $_GET['erro'] === 'vinculado'): ?>
                        <div class="alert alert-danger text-center">❌ NÃO É POSSÍVEL EXCLUIR! Este funcionário possui vínculos no sistema. Exclua os registros relacionados primeiro!</div>
                    <?php endif; ?>

                    <?php if (empty($listaFuncionarios)): ?>
                        <p class="mensagem-vazia text-center">Nenhum funcionário cadastrado ainda.</p>
                    <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-striped table-hover table-bordered">
                            <thead class="table-primary">
                                <tr>
                                    <th>Nome Completo</th>
                                    <th>CPF</th>
                                    <th>Data Nascimento</th>
                                    <th>Telefone</th>
                                    <th>E-mail</th>
                                    <th>Salário</th>
                                    <th>Ações</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($listaFuncionarios as $funcionario): ?>
                                <tr>
                                    <td><?= $funcionario["nome"] . " " . $funcionario["sobrenome"] ?></td>
                                    <td><?= $funcionario["cpf"] ?></td>
                                    <td><?= date('d/m/Y', strtotime($funcionario["nascimento"])) ?></td>
                                    <td><?= $funcionario["telefone"] ?></td>
                                    <td><?= $funcionario["email"] ?></td>
                                    <td>R$ <?= number_format($funcionario["salario"], 2, ',', '.') ?></td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-primary" data-bs-toggle="collapse" data-bs-target="#editar<?= $funcionario['id'] ?>">Editar</button>
                                        <a href="../processamento/acoes.php?excluir=funcionarios&id=<?= $funcionario['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Tem certeza que deseja excluir?')">Excluir</a>
                                    </td>
                                </tr>
                                <!-- 📝 FORMULÁRIO DE EDIÇÃO -->
                                <tr class="collapse" id="editar<?= $funcionario['id'] ?>">
                                    <td colspan="7">
                                        <form action="../processamento/acoes.php?acao=atualizarFuncionario" method="POST" class="p-3 border rounded bg-light">
                                            <input type="hidden" name="id" value="<?= $funcionario['id'] ?>">
                                            <div class="row g-2">
                                                <div class="col-md-2"><input type="text" name="nome" class="form-control" value="<?= $funcionario['nome'] ?>" required></div>
                                                <div class="col-md-2"><input type="text" name="sobrenome" class="form-control" value="<?= $funcionario['sobrenome'] ?>" required></div>
                                                <div class="col-md-1"><input type="text" name="cpf" class="form-control" value="<?= $funcionario['cpf'] ?>" required></div>
                                                <div class="col-md-2"><input type="date" name="nascimento" class="form-control" value="<?= $funcionario['nascimento'] ?>" required></div>
                                                <div class="col-md-2"><input type="text" name="telefone" class="form-control" value="<?= $funcionario['telefone'] ?>" required></div>
                                                <div class="col-md-2"><input type="email" name="email" class="form-control" value="<?= $funcionario['email'] ?>" required></div>
                                                <div class="col-md-1"><input type="number" step="0.01" name="salario" class="form-control" value="<?= $funcionario['salario'] ?>" required></div>
                                                <div class="col-md-12 mt-2"><button type="submit" class="btn btn-primary w-100">Salvar Alterações</button></div>
                                            </div>
                                        </form>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php endif; ?>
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