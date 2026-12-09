<?php include __DIR__ . '/../layout/header.php'; ?>

<div class="page-layout">
    <?php include __DIR__ . '/../layout/nav.php'; ?>

    <div class="content-panel">
        <div class="header-action">
            <h3>Editar Usuário</h3>
        </div>

        <form action="/lp3_projeto/cursos/editar?id=<?= $cursos['id'] ?>" method="POST" class="card-form">
            <div class="form-group">
                <label for="nome">Nome:</label>
                <input type="text" id="nome" name="nome" value="<?= htmlspecialchars($cursos['nome']) ?>" required class="form-control">
            </div>

            <div class="form-group">
                <label for="descricao">Descrição:</label>
                <input type="text" id="nome" name="descricao" value="<?= htmlspecialchars($cursos['descricao']) ?>" required class="form-control">
            </div>

            <div class="form-group">
                <label for="carga_horaria">Carga Horaria:</label>
                <input type="number" id="carga_horaria" name="carga_horaria" step="0.01" value="<?= htmlspecialchars($cursos['carga_horaria']) ?>" required class="form-control">
            </div>

            <div class="form-group">
                <label for="valor">Valor:</label>
                <input type="number" id="valor" name="valor" step="0.01" value="<?= htmlspecialchars($cursos['valor']) ?>" required class="form-control">
            </div>

            <div class="form-group">
                <label for="data_inicio">Data Inicio:</label>
                <input type="date" id="data_inicio" name="data_inicio" value="<?= htmlspecialchars($cursos['data_inicio']) ?>" required class="form-control">
            </div>

            <div class="form-group">
                <label for="nivel">Nivel:</label>
                <input type="text" id="nivel" name="nivel" value="<?= htmlspecialchars($cursos['nivel']) ?>" required class="form-control">
            </div>

            <div class="mt-3 d-flex gap-2">
                <button type="submit" class="btn btn-warning">Atualizar</button>
                <a href="/lp3_projeto/cursos" class="btn btn-secondary">Voltar</a>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>