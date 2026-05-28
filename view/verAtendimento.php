<?php
require_once "../processamento/funcoesBD.php";
$listaAtendimentos = listarAtendimentos();
// Carrega listas para os selects de EDIÇÃO
$listaPacientes = listarPacientesSelect();
$listaProfissionais = listarProfissionaisSelect();
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href='http://fonts.googleapis.com/css?family=Roboto' rel='stylesheet' type='text/css'>
    <link rel="stylesheet" type="text/css" href="../css/style.css">
    <link rel="icon" href="../img/logo_menor.png" type="image/png">
    <title>Clínica Renascer - Ver Atendimentos</title>
</head>
<body>

    <header class="py-3 shadow">
        <div class="container d-flex justify-content-between align-items-center">
            <div id="cabecalho-logo" class="d-flex align-items-center gap-3">
                <img src="../img/logo_menor.png" alt="Logo Clínica Renascer" height="50">
                <h1 class="text-white h4 mb-0">Ver Atendimentos</h1>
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
                <li class="nav-item"><a class="nav-link active" href="cadastroAtendimento.php">Cad. Atendimento</a></li>
                <li class="nav-item"><a class="nav-link" href="verPaciente.php">Ver Pacientes</a></li>
                <li class="nav-item"><a class="nav-link" href="verFuncionario.php">Ver Funcionários</a></li>
                <li class="nav-item"><a class="nav-link" href="verProfissional.php">Ver Profissionais</a></li>
                <li class="nav-item"><a class="nav-link active" href="verAtendimento.php">Ver Atendimentos</a></li>
            </ul>
        </div>
    </nav>

    <section class="conteudo-cadastro py-5">
        <div class="container">
            <div class="card shadow">
                <div class="card-body">
                    <h2 class="card-title text-center text-primary mb-4">Atendimentos Cadastrados</h2>

                    <!-- ✅ MENSAGENS -->
                    <?php if (isset($_GET['sucesso']) && $_GET['sucesso'] === 'cadastrado'): ?>
                        <div class="alert alert-success text-center">✅ Atendimento cadastrado com sucesso!</div>
                    <?php endif; ?>
                    <?php if (isset($_GET['sucesso']) && $_GET['sucesso'] === 'excluido'): ?>
                        <div class="alert alert-success text-center">✅ Atendimento excluído com sucesso!</div>
                    <?php endif; ?>
                    <?php if (isset($_GET['sucesso']) && $_GET['sucesso'] === 'atualizado'): ?>
                        <div class="alert alert-success text-center">✅ Atendimento atualizado com sucesso!</div>
                    <?php endif; ?>
                    
                    <!--  ERRO -->
                    <?php if (isset($_GET['erro']) && $_GET['erro'] === 'vinculado'): ?>
                        <div class="alert alert-danger text-center">❌ NÃO É POSSÍVEL EXCLUIR! Este atendimento possui vínculos no sistema.</div>
                    <?php endif; ?>

                    <?php if (empty($listaAtendimentos)): ?>
                        <p class="mensagem-vazia text-center">Nenhum atendimento cadastrado ainda.</p>
                    <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-striped table-hover table-bordered">
                            <thead class="table-primary">
                                <tr>
                                    <th>Paciente</th>
                                    <th>Profissional</th>
                                    <th>Data</th>
                                    <th>Descrição</th>
                                    <th>Ações</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($listaAtendimentos as $atendimento): ?>
                                <tr>
                                    <td><?= $atendimento["paciente_nome"] ?></td>
                                    <td><?= $atendimento["profissional_nome"] ?></td>
                                    <td><?= date('d/m/Y H:i', strtotime($atendimento["data_completa"])) ?></td>
                                    <td><?= $atendimento["descricao"] ?></td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-primary" data-bs-toggle="collapse" data-bs-target="#editar<?= $atendimento['id'] ?>">Editar</button>
                                        <a href="../processamento/acoes.php?excluir=atendimentos&id=<?= $atendimento['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Tem certeza que deseja excluir?')">Excluir</a>
                                    </td>
                                </tr>

                                <tr class="collapse" id="editar<?= $atendimento['id'] ?>">
                                    <td colspan="5">
                                        <form action="../processamento/acoes.php?acao=atualizarAtendimento" method="POST" class="p-3 border rounded bg-light">
                                            <input type="hidden" name="id" value="<?= $atendimento['id'] ?>">
                                            <div class="row g-3">
                                                <div class="col-md-3">
                                                    <label class="form-label">Paciente:</label>
                                                    <select name="id_paciente" class="form-select" required>
                                                        <?php foreach ($listaPacientes as $p): ?>
                                                            <option value="<?= $p['id'] ?>" <?= ($p['id'] == $atendimento['id_paciente']) ? 'selected' : '' ?>>
                                                                <?= $p['nome'] . " " . $p['sobrenome'] ?>
                                                            </option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </div>
                                                <div class="col-md-3">
                                                    <label class="form-label">Profissional:</label>
                                                    <select name="id_profissional" class="form-select" required>
                                                        <?php foreach ($listaProfissionais as $pr): ?>
                                                            <option value="<?= $pr['id'] ?>" <?= ($pr['id'] == $atendimento['id_profissional']) ? 'selected' : '' ?>>
                                                                <?= $pr['nome'] . " " . $pr['sobrenome'] ?>
                                                            </option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </div>
                                                <div class="col-md-3">
                                                    <label class="form-label">Data/Hora:</label>
                                                    <input type="datetime-local" name="data_atendimento" class="form-control" value="<?= date('Y-m-d\TH:i', strtotime($atendimento['data_atendimento'])) ?>" required>
                                                </div>
                                                <div class="col-md-3">
                                                    <label class="form-label">Descrição:</label>
                                                    <textarea name="descricao" class="form-control" rows="3" required><?= $atendimento['descricao'] ?></textarea>
                                                </div>
                                                <div class="col-md-12">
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