<?php
    require_once "../processamento/funcoesBD.php";
    $tabela = $_GET['tabela'] ?? '';
    $id = $_GET['id'] ?? 0;
    $dados = [];

    if ($tabela === 'pacientes') $dados = buscarPacientePorId($id);
    if ($tabela === 'funcionarios') $dados = buscarFuncionarioPorId($id);
    if ($tabela === 'profissionais') $dados = buscarProfissionalPorId($id);
?>

<div class="modal-header">
    <h5 class="modal-title">Editar Cadastro</h5>
    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
</div>
<div class="modal-body">
    <form id="formEditar" action="../processamento/acoes.php?acao=editar&tabela=<?= $tabela ?>&id=<?= $id ?>" method="POST">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Nome:</label>
                <input type="text" name="nome" class="form-control" value="<?= $dados['nome'] ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Sobrenome:</label>
                <input type="text" name="sobrenome" class="form-control" value="<?= $dados['sobrenome'] ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">CPF:</label>
                <input type="text" name="cpf" class="form-control" value="<?= $dados['cpf'] ?>" placeholder="000.000.000-00" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Data de Nascimento:</label>
                <input type="date" name="nascimento" class="form-control" value="<?= $dados['nascimento'] ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Telefone:</label>
                <input type="text" name="telefone" class="form-control" value="<?= $dados['telefone'] ?>" placeholder="(00) 00000-0000" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">E-mail:</label>
                <input type="email" name="email" class="form-control" value="<?= $dados['email'] ?>" required>
            </div>

            <?php if ($tabela === 'pacientes'): ?>
            <div class="col-md-12">
                <label class="form-label">Senha:</label>
                <input type="password" name="senha" class="form-control" value="<?= $dados['senha'] ?>" required>
            </div>
            <?php endif; ?>

            <?php if ($tabela === 'funcionarios'): ?>
            <div class="col-md-12">
                <label class="form-label">Salário:</label>
                <input type="number" step="0.01" name="salario" class="form-control" value="<?= $dados['salario'] ?>" placeholder="0,00" required>
            </div>
            <?php endif; ?>

            <?php if ($tabela === 'profissionais'): ?>
            <div class="col-md-6">
                <label class="form-label">Número de Registro:</label>
                <input type="text" name="registro" class="form-control" value="<?= $dados['registro'] ?>" placeholder="CRM/CRP/COREN 000000" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Especialidade:</label>
                <input type="text" name="especialidade" class="form-control" value="<?= $dados['especialidade'] ?>" placeholder="Ex: Psicologia, Psiquiatria" required>
            </div>
            <?php endif; ?>

            <div class="col-12">
                <button type="submit" class="btn btn-primary w-100">Atualizar</button>
            </div>
        </div>
    </form>
</div>