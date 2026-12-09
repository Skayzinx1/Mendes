<?php

class CursoController
{

    private $model;

    public function __construct()
    {
        $this->model = new Curso();
    }

    public function index()
    {

        $cursos = $this->model->listar();
        require_once __DIR__ . '/../views/cursos/index.php';
    }

    public function adicionar()
    {

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $nome = filter_input(INPUT_POST, 'nome', FILTER_SANITIZE_SPECIAL_CHARS);
            $descricao = filter_input(INPUT_POST, 'descricao', FILTER_SANITIZE_SPECIAL_CHARS);
            $carga_horaria = filter_input(INPUT_POST, 'carga_horaria', FILTER_VALIDATE_INT);
            $valor = filter_input(INPUT_POST, 'valor', FILTER_VALIDATE_FLOAT);
            $data_inicio = filter_input(INPUT_POST, 'data_inicio', FILTER_SANITIZE_SPECIAL_CHARS);
            $nivel = filter_input(INPUT_POST, 'nivel', FILTER_SANITIZE_SPECIAL_CHARS);

            if ($nome && $descricao && $carga_horaria && $valor && $data_inicio && $nivel) {

                $this->model->salvar($nome, $descricao, $carga_horaria, $valor, $data_inicio, $nivel);

                header('Location: /lp3_projeto/cursos');
                exit;
            }
        }

        require_once __DIR__ . '/../views/cursos/criar.php';
    }

    public function editar()
    {

        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if (!$id) {

            header('Location: /lp3_projeto/cursos');
            exit;
        }

        // Verifica se houve POST e faz a gravação dos dados no banco.
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $nome = filter_input(INPUT_POST, 'nome', FILTER_SANITIZE_SPECIAL_CHARS);
            $descricao = filter_input(INPUT_POST, 'descricao', FILTER_SANITIZE_SPECIAL_CHARS);
            $carga_horaria = filter_input(INPUT_POST, 'carga_horaria', FILTER_VALIDATE_INT);
            $valor = filter_input(INPUT_POST, 'valor', FILTER_VALIDATE_FLOAT);
            $data_inicio = filter_input(INPUT_POST, 'data_inicio', FILTER_SANITIZE_SPECIAL_CHARS);
            $nivel = filter_input(INPUT_POST, 'nivel', FILTER_SANITIZE_SPECIAL_CHARS);

            if ($nome && $descricao && $carga_horaria && $valor && $data_inicio && $nivel) {

                $this->model->atualizar($nome, $descricao, $carga_horaria, $valor, $data_inicio, $nivel, $id);

                header('Location: /lp3_projeto/cursos');
                exit;
            }
        }

        // Busca dados do Categoria selecionado e carrega tela com os dados.

        $cursos = $this->model->buscarPorId($id);

        if (!$cursos) {
            header('Location: /lp3_projeto/cursos');
            exit;
        }

        require_once __DIR__ . '/../views/cursos/editar.php';
    }

    public function excluir()
    {

        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if ($id) {

            $this->model->excluir($id);
        }

        header('Location: /lp3_projeto/cursos');
        exit;
    }
}
