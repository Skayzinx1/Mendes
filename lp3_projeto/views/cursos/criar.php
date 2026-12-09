<?php include __DIR__ . '/../layout/header.php'; ?>

<div class="page-layout">
    <?php include __DIR__ . '/../layout/nav.php'; ?>

    <div class="content-panel">
        <div class="header-action">
            <h3>Cadastrar Nova Categoria</h3>
        </div>

        <form action="/lp3_projeto/cursos/adicionar" method="POST" class="card-form">
            <div class="form-group">
                <label for="nome">Nome do curso:</label>
                <input type="text" id="nome" name="nome" required class="form-control" placeholder="Ex: Teste">
            </div>

            <div class="form-group">
                <label for="descricao">Descrição:</label>
                <input type="text" id="nome" name="descricao" required class="form-control" placeholder="Ex: Bla bla bla...">
            </div>

            <div class="form-group">
                <label for="carga_horaria">Carga Horaria:</label>
                <input type="number" id="carga_horaria" name="carga_horaria" required class="form-control" placeholder="Ex: 100">
            </div>

            <div class="form-group">
                <label for="valor">Valor: </label>
                <input type="number" id="valor" name="valor" step="0.01" required class="form-control" placeholder="Ex: 100">
            </div>

            <div class="form-group">
                <label for="data_inicio">data_inicio:</label>
                <input type="date" id="data_inicio" name="data_inicio" required class="form-control">
            </div>

            <div class="form-group">
                <label for="nivel">Nivel:</label>
                <input type="text" id="nome" name="nivel" required class="form-control" placeholder="Ex: Bla bla bla...">
            </div>

            <div class="mt-3 d-flex gap-2">
                <button type="submit" class="btn btn-success">Salvar</button>
                <a href="/lp3_projeto/cursos" class="btn btn-secondary">Voltar</a>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>