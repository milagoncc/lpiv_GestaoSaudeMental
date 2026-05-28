<?php
    require_once "../processamento/funcoesBD.php";
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href='http://fonts.googleapis.com/css?family=Roboto' rel='stylesheet' type='text/css'>
    <link rel="stylesheet" type="text/css" href="../css/style.css">
    <link rel="icon" href="../img/logo_menor.png" type="image/png">
    <title>Clínica Renascer - Página Inicial</title>
</head>
<body>

    <header class="py-3 shadow">
        <div class="container d-flex justify-content-between align-items-center">
            <div id="cabecalho-logo" class="d-flex align-items-center gap-3">
                <img src="../img/logo_menor.png" alt="Logo Clínica Renascer" height="50">
                <h1 class="text-white h4 mb-0">Clínica Renascer</h1>
            </div>
            <div id="cabecalho-logout">
                <a href="login.php" class="text-white text-decoration-none fw-bold">Login</a>
            </div>
        </div>
    </header>

    <nav class="menu-horizontal">
        <div class="container">
            <ul class="nav">
                <!-- LINHA 1 -->
                <li class="nav-item"><a class="nav-link" href="home.php">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="cadastroPaciente.php">Cad. Paciente</a></li>
                <li class="nav-item"><a class="nav-link" href="cadastroFuncionario.php">Cad. Funcionário</a></li>
                <li class="nav-item"><a class="nav-link" href="cadastroProfissional.php">Cad. Profissional</a></li>
                <li class="nav-item"><a class="nav-link" href="cadastroAtendimento.php">Cad. Atendimento</a></li>
                <!-- LINHA 2 -->
                <li class="nav-item"><a class="nav-link" href="verPaciente.php">Ver Pacientes</a></li>
                <li class="nav-item"><a class="nav-link" href="verFuncionario.php">Ver Funcionários</a></li>
                <li class="nav-item"><a class="nav-link" href="verProfissional.php">Ver Profissionais</a></li>
                <li class="nav-item"><a class="nav-link" href="verAtendimento.php">Ver Atendimentos</a></li>
            </ul>
        </div>
    </nav>

    <section class="conteudo-cadastro py-5">
        <div class="container">
            <div class="card shadow mx-auto" style="max-width: 900px;">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <h2 class="text-primary mb-4">Bem-vindo à Clínica Renascer</h2>
                            <p class="lead">
                                Oferecemos atendimento humanizado e de qualidade, com uma equipe especializada para cuidar de você e da sua família. 
                                Nosso objetivo é promover saúde, bem-estar e qualidade de vida para todos os nossos pacientes.
                            </p>
                            <p>
                                Aqui você encontra estrutura completa e profissionais capacitados nas mais diversas áreas da saúde.
                            </p>
                        </div>
                        <div class="col-md-6 text-center">
                            <img src="../img/logo_total.png" alt="Imagem da Clínica Renascer" class="img-fluid rounded shadow" style="max-height: 350px;">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="bg-light py-4 border-top">
        <div class="container text-center">
            <img src="../img/footer-login.png" alt="Rodapé" class="mb-3 rodape-imagem">
            <hr>
            <p class="mb-0">© 2026 Clínica Renascer. Todos os direitos reservados</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>