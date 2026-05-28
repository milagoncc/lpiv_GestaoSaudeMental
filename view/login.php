<?php
session_start();
if (isset($_SESSION['usuario'])) {
    header("Location: home.php");
    exit;
}
?>
<!DOCTYPE html>

<head>
    <meta charset="UTF-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href='http://fonts.googleapis.com/css?family=Roboto' rel='stylesheet' type='text/css'>
    <link rel="stylesheet" type="text/css" href="../css/style.css">
    <link rel="icon" href="../img/logo_menor.png" type="image/png">
    <title>Clínica Renascer - Login -</title>
</head>

<body>
    <header class="py-3 shadow">
        <div class="container d-flex justify-content-between align-items-center">
            <div id="cabecalho-logo" class="d-flex align-items-center gap-3">
                <img src="../img/logo_menor.png" alt="Logo Clínica Renascer" height="50">
                <h1 class="text-white h4 mb-0">Login</h1>
            </div>
            <div id="cabecalho-logout">
                <a href="home.php" class="text-white text-decoration-none fw-bold">Início</a>
            </div>
        </div>
    </header>    
    <div class='py-3 shadow'>
        <div class="card shadow mx-auto" style="max-width: 400px;">
            <div class="card-body">
                <h2 class="text-center text-primary mb-4">Login</h2>
                
                <?php if (isset($_GET['erro'])): ?>
                    <div class="alert alert-danger text-center">E-mail ou senha inválidos!</div>
                <?php endif; ?>
                <?php if (isset($_GET['sucesso'])): ?>
                    <div class="alert alert-success text-center">Senha alterada com sucesso! Faça login.</div>
                <?php endif; ?>

                <form action="../processamento/acoes.php?acao=login" method="POST">
                    <div class="mb-3">
                        <label class="form-label">E-mail</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Senha</label>
                        <input type="password" name="senha" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Entrar</button>
                    <a href="recuperarSenha.php" class="d-block text-center mt-2">Esqueci minha senha</a>
                </form>
            </div>
        </div>
    </div>
</body>
</html>