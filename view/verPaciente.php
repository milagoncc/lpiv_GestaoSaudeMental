<?php
require_once "../processamento/funcoesBD.php";
$listaPacientes = listarPacientes();
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href='http://fonts.googleapis.com/css?family=Roboto' rel='stylesheet' type='text/css'>
    <link rel="stylesheet" type="text/css" href="../css/style.css">
    <link rel="icon" href="../img/logo_menor.png" type="image/png">
    <title>Clínica Renascer - Ver Pacientes</title>
</head>
<body>

    <header class="py-3 shadow">
        <div class="container d-flex justify-content-between align-items-center">
            <div id="cabecalho-logo" class="d-flex align-items-center gap-3">
                <img src="../img/logo_menor.png" alt="Logo Clínica Renascer" height="50">
                <h1 class="text-white h4 mb-0">Ver Pacientes</h1>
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
                <li class="nav-item"><a class="nav-link" href="cadastroProfissional.php">Cad. Profissional</a></li>
                <li class="nav-item"><a class="nav-link" href="cadastroAtendimento.php">Cad. Atendimento</a></li>
                <li class="nav-item"><a class="nav-link active" href="verPaciente.php">Ver Pacientes</a></li>
                <li class="nav-item"><a class="nav-link" href="verFuncionario.php">Ver Funcionários</a></li>
                <li class="nav-item"><a class="nav-link" href="verProfissional.php">Ver Profissionais</a></li>
                <li class="nav-item"><a class="nav-link" href="verAtendimento.php">Ver Atendimentos</a></li>
            </ul>
        </div>
    </nav>

    <section class="conteudo-cadastro py-5">
        <div class="container">
            <div class="card shadow">
                <div class="card-body">
                    <h2 class="card-title text-center text-primary mb-4">Pacientes Cadastrados</h2>

                    <!-- ✅ MENSAGENS -->
                    <?php if (isset($_GET['sucesso']) && $_GET['sucesso'] === 'cadastrado'): ?>
                        <div class="alert alert-success text-center">✅ Paciente cadastrado com sucesso!</div>
                    <?php endif; ?>
                    <?php if (isset($_GET['sucesso']) && $_GET['sucesso'] === 'excluido'): ?>
                        <div class="alert alert-success text-center">✅ Paciente excluído com sucesso!</div>
                    <?php endif; ?>
                    <?php if (isset($_GET['sucesso']) && $_GET['sucesso'] === 'atualizado'): ?>
                        <div class="alert alert-success text-center">✅ Paciente atualizado com sucesso!</div>
                    <?php endif; ?>
                    
                    <!-- ❌ MENSAGEM DE ERRO ESPECÍFICA COMO VOCÊ PEDIU -->
                    <?php if (isset($_GET['erro']) && $_GET['erro'] === 'vinculado'): ?>
                        <div class="alert alert-danger text-center">❌ NÃO É POSSÍVEL EXCLUIR! Este paciente possui atendimentos marcados no sistema. Exclua os atendimentos primeiro!</div>
                    <?php endif; ?>

                    <?php if (empty($listaPacientes)): ?>
                        <p class="mensagem-vazia text-center">Nenhum paciente cadastrado ainda.</p>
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
                                    <th>Ações</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($listaPacientes as $paciente): ?>
                                <tr>
                                    <td><?= $paciente["nome"] . " " . $paciente["sobrenome"] ?></td>
                                    <td><?= $paciente["cpf"] ?></td>
                                    <td><?= date('d/m/Y', strtotime($paciente["nascimento"])) ?></td>
                                    <td><?= $paciente["telefone"] ?></td>
                                    <td><?= $paciente["email"] ?></td>
                                    <td>
                                        <!-- Botão para abrir o formulário de edição na mesma página -->
                                        <button class="btn btn-sm btn-outline-primary" data-bs-toggle="collapse" data-bs-target="#editar<?= $paciente['id'] ?>">Editar</button>
                                        <a href="../processamento/acoes.php?excluir=pacientes&id=<?= $paciente['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Tem certeza que deseja excluir?')">Excluir</a>
                                    </td>
                                </tr>
                                <!-- 📝 Formulário de edição que aparece ao clicar no botão -->
                                <tr class="collapse" id="editar<?= $paciente['id'] ?>">
                                    <td colspan="6">
                                        <form action="../processamento/acoes.php?acao=atualizarPaciente" method="POST" class="p-3 border rounded bg-light">
                                            <input type="hidden" name="id" value="<?= $paciente['id'] ?>">
                                            <div class="row g-2">
                                                <div class="col-md-2">
                                                    <input type="text" name="nome" class="form-control" value="<?= $paciente['nome'] ?>" required>
                                                </div>
                                                <div class="col-md-2">
                                                    <input type="text" name="sobrenome" class="form-control" value="<?= $paciente['sobrenome'] ?>" required>
                                                </div>
                                                <div class="col-md-2">
                                                    <input type="text" name="cpf" class="form-control" value="<?= $paciente['cpf'] ?>" required>
                                                </div>
                                                <div class="col-md-2">
                                                    <input type="date" name="nascimento" class="form-control" value="<?= $paciente['nascimento'] ?>" required>
                                                </div>
                                                <div class="col-md-2">
                                                    <input type="text" name="telefone" class="form-control" value="<?= $paciente['telefone'] ?>" required>
                                                </div>
                                                <div class="col-md-2">
                                                    <input type="email" name="email" class="form-control" value="<?= $paciente['email'] ?>" required>
                                                </div>
                                                <div class="col-md-3 mt-2">
                                                    <input type="password" name="senha" class="form-control" value="<?= $paciente['senha'] ?>" required>
                                                </div>
                                                <div class="col-md-3 mt-2">
                                                    <button type="submit" class="btn btn-primary w-100">Salvar Alterações</button>
                                                </div>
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