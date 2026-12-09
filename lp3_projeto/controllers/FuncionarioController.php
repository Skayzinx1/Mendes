<?php

class FuncionarioController
{

    private $model;

    public function __construct()
    {
        $this->model = new Funcionario();
    }

    // Tela da lista
    public function index()
    {

        $funcionarios = $this->model->listar();
        require_once __DIR__ . '/../views/funcionarios/index.php';
    }

    // Tela de cadastro (GET mostra o formulário, POST salva)
    public function adicionar()
    {

        $erro = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $nome = trim(filter_input(INPUT_POST, 'nome') ?? '');
            $cargo = trim(filter_input(INPUT_POST, 'cargo') ?? '');
            // Aceita salário com vírgula: "3500,50" vira 3500.50
            $salario = filter_var(str_replace(',', '.', filter_input(INPUT_POST, 'salario') ?? ''), FILTER_VALIDATE_FLOAT);
            $data_admissao = filter_input(INPUT_POST, 'data_admissao');
            $observacoes = trim(filter_input(INPUT_POST, 'observacoes') ?? '');
            // Checkbox: só chega no POST quando está marcado
            $ativo = isset($_POST['ativo']) ? 1 : 0;

            if ($nome) {

                $this->model->salvar(
                    $nome,
                    $cargo !== '' ? $cargo : null,                 // vazio vira NULL no banco
                    $salario !== false ? $salario : null,
                    $data_admissao ? $data_admissao : null,
                    $observacoes !== '' ? $observacoes : null,
                    $ativo
                );

                header('Location: /lp3_projeto/funcionarios');
                exit;
            }

            $erro = 'Preencha o nome do funcionário.';
        }

        require_once __DIR__ . '/../views/funcionarios/criar.php';
    }

    // Tela de edição (GET mostra preenchido, POST atualiza)
    public function editar()
    {

        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if (!$id) {

            header('Location: /lp3_projeto/funcionarios');
            exit;
        }

        $erro = null;

        // Verifica se houve POST e faz a gravação dos dados no banco.
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $nome = trim(filter_input(INPUT_POST, 'nome') ?? '');
            $cargo = trim(filter_input(INPUT_POST, 'cargo') ?? '');
            $salario = filter_var(str_replace(',', '.', filter_input(INPUT_POST, 'salario') ?? ''), FILTER_VALIDATE_FLOAT);
            $data_admissao = filter_input(INPUT_POST, 'data_admissao');
            $observacoes = trim(filter_input(INPUT_POST, 'observacoes') ?? '');
            $ativo = isset($_POST['ativo']) ? 1 : 0;

            if ($nome) {

                $this->model->atualizar(
                    $nome,
                    $cargo !== '' ? $cargo : null,
                    $salario !== false ? $salario : null,
                    $data_admissao ? $data_admissao : null,
                    $observacoes !== '' ? $observacoes : null,
                    $ativo,
                    $id
                );

                header('Location: /lp3_projeto/funcionarios');
                exit;
            }

            $erro = 'Preencha o nome do funcionário.';
        }

        // Busca dados do funcionário selecionado e carrega tela com os dados.

        $funcionario = $this->model->buscarPorId($id);

        if (!$funcionario) {
            header('Location: /lp3_projeto/funcionarios');
            exit;
        }

        require_once __DIR__ . '/../views/funcionarios/editar.php';
    }

    public function excluir()
    {

        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if ($id) {

            $this->model->excluir($id);
        }

        header('Location: /lp3_projeto/funcionarios');
        exit;
    }
}
