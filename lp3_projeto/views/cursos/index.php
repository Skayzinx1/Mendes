<?php include __DIR__ . '/../layout/header.php'; ?>

<div class="page-layout">
    <?php include __DIR__ . '/../layout/nav.php'; ?>

    <div class="content-panel">
        <div class="header-action">
            <h3>Cursos Cadastrados</h3>
            <a href="/lp3_projeto/cursos/adicionar" class="btn btn-success btn-sm">+ Novo Curso</a>
        </div>

        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome do curso</th>
                    <th>Descrição</th>
                    <th>Carga Horaria</th>
                    <th>Valor</th>
                    <th>Data Inicio</th>
                    <th>Nivel</th>
                    <th class="text-center">Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($cursos)): ?>
                    <?php foreach ($cursos as $cur): ?>
                        <tr>
                            <td><?= $cur['id'] ?></td>
                            <td><?= htmlspecialchars($cur['nome']) ?></td>
                            <td><?= htmlspecialchars($cur['descricao']) ?></td>
                            <td><?= htmlspecialchars($cur['carga_horaria']) ?></td>
                            <td><?= htmlspecialchars($cur['valor']) ?></td>
                            <td><?= htmlspecialchars($cur['data_inicio']) ?></td>
                            <td><?= htmlspecialchars($cur['nivel']) ?></td>
                            <td class="text-center">
                                <a href="/lp3_projeto/cursos/editar?id=<?= $cur['id'] ?>" class="btn btn-warning btn-sm">Editar</a>

                                <a href="/lp3_projeto/cursos/excluir?id=<?= $cur['id'] ?>" 
                                   class="btn btn-danger btn-sm" 
                                   onclick="return confirm('Tem certeza que deseja excluir este usuário?');">
                                   Excluir
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="8" style="text-align: center;">Nenhum curso cadastrado.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>