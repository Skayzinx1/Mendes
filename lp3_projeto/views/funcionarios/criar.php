<?php include __DIR__ . '/../layout/header.php'; ?>

<div class="page-layout">
    <?php include __DIR__ . '/../layout/nav.php'; ?>

    <div class="content-panel">
        <div class="header-action">
            <h3>Cadastrar Novo Funcionário</h3>
        </div>

        <?php if (!empty($erro)): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($erro) ?></div>
        <?php endif; ?>

        <form action="/lp3_projeto/funcionarios/adicionar" method="POST" class="card-form">
            <div class="form-group">
                <label for="nome">Nome:</label>
                <input type="text" id="nome" name="nome" required maxlength="100" class="form-control" placeholder="Ex: Maria da Silva">
            </div>

            <div class="form-group">
                <label for="cargo">Cargo:</label>
                <input type="text" id="cargo" name="cargo" maxlength="60" class="form-control" placeholder="Ex: Eletricista">
            </div>

            <div class="form-group">
                <label for="salario">Salário:</label>
                <input type="text" id="salario" name="salario" inputmode="decimal" class="form-control" placeholder="Ex: 3500,50">
            </div>

            <div class="form-group">
                <label for="data_admissao">Data de admissão:</label>
                <input type="date" id="data_admissao" name="data_admissao" class="form-control">
            </div>

            <div class="form-group">
                <label for="observacoes">Observações:</label>
                <textarea id="observacoes" name="observacoes" rows="3" class="form-control" placeholder="Ex: Turno da manhã"></textarea>
            </div>

            <div class="form-check mt-2">
                <input type="checkbox" id="ativo" name="ativo" value="1" class="form-check-input" checked>
                <label for="ativo" class="form-check-label">Ativo</label>
            </div>

            <div class="mt-3 d-flex gap-2">
                <button type="submit" class="btn btn-success">Salvar</button>
                <a href="/lp3_projeto/funcionarios" class="btn btn-secondary">Voltar</a>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>
