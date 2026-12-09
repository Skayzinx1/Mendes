<?php include __DIR__ . '/../layout/header.php'; ?>

<div class="page-layout">
    <?php include __DIR__ . '/../layout/nav.php'; ?>

    <div class="content-panel">
        <div class="header-action">
            <h3>Editar Funcionário</h3>
        </div>

        <?php if (!empty($erro)): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($erro) ?></div>
        <?php endif; ?>

        <form action="/lp3_projeto/funcionarios/editar?id=<?= $funcionario['id'] ?>" method="POST" class="card-form">
            <div class="form-group">
                <label for="nome">Nome:</label>
                <input type="text" id="nome" name="nome" value="<?= htmlspecialchars($funcionario['nome']) ?>" required maxlength="100" class="form-control">
            </div>

            <div class="form-group">
                <label for="cargo">Cargo:</label>
                <input type="text" id="cargo" name="cargo" value="<?= htmlspecialchars($funcionario['cargo'] ?? '') ?>" maxlength="60" class="form-control">
            </div>

            <div class="form-group">
                <label for="salario">Salário:</label>
                <?php // 3500.50 do banco aparece como 3500,50 ?>
                <input type="text" id="salario" name="salario" value="<?= htmlspecialchars(str_replace('.', ',', $funcionario['salario'] ?? '')) ?>" inputmode="decimal" class="form-control">
            </div>

            <div class="form-group">
                <label for="data_admissao">Data de admissão:</label>
                <input type="date" id="data_admissao" name="data_admissao" value="<?= htmlspecialchars($funcionario['data_admissao'] ?? '') ?>" class="form-control">
            </div>

            <div class="form-group">
                <label for="observacoes">Observações:</label>
                <textarea id="observacoes" name="observacoes" rows="3" class="form-control"><?= htmlspecialchars($funcionario['observacoes'] ?? '') ?></textarea>
            </div>

            <div class="form-check mt-2">
                <input type="checkbox" id="ativo" name="ativo" value="1" class="form-check-input" <?= $funcionario['ativo'] ? 'checked' : '' ?>>
                <label for="ativo" class="form-check-label">Ativo</label>
            </div>

            <div class="mt-3 d-flex gap-2">
                <button type="submit" class="btn btn-warning">Atualizar</button>
                <a href="/lp3_projeto/funcionarios" class="btn btn-secondary">Voltar</a>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>
