<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="../css/style.css">
    <title>Clínica Renascer - Recuperar Senha</title>
</head>
<body class="bg-light d-flex align-items-center vh-100">
    <div class="container">
        <div class="card shadow mx-auto" style="max-width: 400px;">
            <div class="card-body">
                <h2 class="text-center text-primary mb-4">Alterar Senha</h2>
                
                <?php if (isset($_GET['erro'])): ?>
                    <div class="alert alert-danger text-center">E-mail não cadastrado!</div>
                <?php endif; ?>

                <form action="../processamento/acoes.php?acao=recuperarSenha" method="POST">
                    <div class="mb-3">
                        <label class="form-label">Seu E-mail cadastrado</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nova Senha</label>
                        <input type="password" name="novaSenha" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Salvar Nova Senha</button>
                    <a href="login.php" class="d-block text-center mt-2">Voltar ao Login</a>
                </form>
            </div>
        </div>
    </div>
</body>
</html>