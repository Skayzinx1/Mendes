<?php include __DIR__ . '/../layout/header.php'; ?>

<div class="page-layout">
    <?php include __DIR__ . '/../layout/nav.php'; ?>

    <div class="content-panel">
        <div class="header-action">
            <h3>Funcionários Cadastrados</h3>
            <a href="/lp3_projeto/funcionarios/adicionar" class="btn btn-success btn-sm">+ Novo Funcionário</a>
        </div>

        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>Cargo</th>
                    <th>Salário</th>
                    <th>Admissão</th>
                    <th>Observações</th>
                    <th>Ativo</th>
                    <th class="text-center">Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($funcionarios)): ?>
                    <?php foreach ($funcionarios as $fun): ?>
                        <tr>
                            <td><?= $fun['id'] ?></td>
                            <td><?= htmlspecialchars($fun['nome']) ?></td>
                            <td><?= htmlspecialchars($fun['cargo'] ?? '-') ?></td>
                            <?php // 3500.5 vira "R$ 3.500,50" ?>
                            <td><?= $fun['salario'] !== null ? 'R$ ' . number_format($fun['salario'], 2, ',', '.') : '-' ?></td>
                            <?php // 2026-12-09 vira "09/12/2026" ?>
                            <td><?= $fun['data_admissao'] ? date('d/m/Y', strtotime($fun['data_admissao'])) : '-' ?></td>
                            <td><?= htmlspecialchars($fun['observacoes'] ?? '') ?></td>
                            <td>
                                <?php if ($fun['ativo']): ?>
                                    <span class="badge bg-success">Sim</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary">Não</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <a href="/lp3_projeto/funcionarios/editar?id=<?= $fun['id'] ?>" class="btn btn-warning btn-sm">Editar</a>

                                <a href="/lp3_projeto/funcionarios/excluir?id=<?= $fun['id'] ?>"
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Tem certeza que deseja excluir este funcionário?');">
                                   Excluir
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="8" style="text-align: center;">Nenhum funcionário cadastrado.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>
