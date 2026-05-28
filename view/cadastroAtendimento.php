<?php
require_once "../processamento/funcoesBD.php";

// Pegar lista de pacientes e profissionais para exibir nos selects
$listaPacientes = listarPacientesSelect();
$listaProfissionais = listarProfissionaisSelect();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $dados = [
        "id_paciente"      => $_POST["id_paciente"], // vem do select
        "id_profissional"  => $_POST["id_profissional"], // vem do select
        "data_atendimento" => $_POST["data_atendimento"],
        "descricao"        => $_POST["descricao"]
    ];
    cadastrarAtendimento($dados);
    header("Location: verAtendimento.php?sucesso=cadastrado");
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
    <title>Clínica Renascer - Cadastro Atendimento</title>
</head>
<body>

    <header class="py-3 shadow">
        <div class="container d-flex justify-content-between align-items-center">
            <div id="cabecalho-logo" class="d-flex align-items-center gap-3">
                <img src="../img/logo_menor.png" alt="Logo Clínica Renascer" height="50">
                <h1 class="text-white h4 mb-0">Cadastro Atendimento</h1>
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
                <li class="nav-item"><a class="nav-link" href="verAtendimento.php">Ver Atendimentos</a></li>
            </ul>
        </div>
    </nav>

    <section class="conteudo-cadastro py-5">
        <div class="container">
            <div class="card shadow mx-auto" style="max-width: 800px;">
                <div class="card-body">
                    <h2 class="card-title text-center text-primary mb-4">Dados do Atendimento</h2>

                    <?php if (isset($_GET['sucesso']) && $_GET['sucesso'] === 'atualizado'): ?>
                        <div class="alert alert-success text-center">✅ Dados atualizados com sucesso!</div>
                    <?php endif; ?>

                    <form action="" method="POST">
                        <div class="row g-3">
                            <!-- ✅ AGORA É LISTA DE NOMES, NÃO MAIS ID DIGITADO -->
                            <div class="col-md-6">
                                <label class="form-label">Paciente:</label>
                                <select name="id_paciente" class="form-select" required>
                                    <option value="">Selecione um paciente</option>
                                    <?php foreach ($listaPacientes as $paciente): ?>
                                        <option value="<?= $paciente['id'] ?>">
                                            <?= $paciente['nome'] . " " . $paciente['sobrenome'] ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Profissional:</label>
                                <select name="id_profissional" class="form-select" required>
                                    <option value="">Selecione um profissional</option>
                                    <?php foreach ($listaProfissionais as $profissional): ?>
                                        <option value="<?= $profissional['id'] ?>">
                                            <?= $profissional['nome'] . " " . $profissional['sobrenome'] ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="col-md-12">
                                <label class="form-label">Data e Hora do Atendimento:</label>
                                <input type="datetime-local" name="data_atendimento" class="form-control" required>
                            </div>
                            <div class="col-md-12">
                                <label class="form-label">Descrição / Observações:</label>
                                <textarea name="descricao" class="form-control" rows="5" required></textarea>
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