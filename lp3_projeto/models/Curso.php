<?php

require_once __DIR__ . '/../config/Database.php';

class Curso
{

    private $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function listar()
    {

        $stnt = $this->db->query("select * from cursos order by id asc");

        return $stnt->fetchALL();
    }

    public function salvar(string $nome, string $descricao, int $carga_horaria, float $valor, string $data_inicio, string $nivel)
        {

            $sql = "insert into cursos(nome, descricao, carga_horaria, valor, data_inicio, nivel) values (:nome, :descricao, :carga_horaria, :valor, :data_inicio, :nivel)";
            $stnt = $this->db->prepare($sql);
            $values = [

                "nome" => $nome,
                "descricao" => $descricao,
                "carga_horaria" => $carga_horaria,
                "valor" => $valor,
                "data_inicio" => $data_inicio,
                "nivel" => $nivel

            ];

            return $stnt->execute($values);
        }

        public function atualizar(string $nome, string $descricao, int $carga_horaria, float $valor, string $data_inicio, string $nivel, int $id)
        {

            $sql = "UPDATE cursos SET nome = :nome, descricao = :descricao, carga_horaria = :carga_horaria, valor = :valor, data_inicio = :data_inicio, nivel = :nivel WHERE id = :id";
            $stnt = $this->db->prepare($sql);
            $values = [

                "nome" => $nome,
                "descricao" => $descricao,
                "carga_horaria" => $carga_horaria,
                "valor" => $valor,
                "data_inicio" => $data_inicio,
                "nivel" => $nivel,
                "id" => $id

            ];

            return $stnt->execute($values);
        }

        public function buscarPorId(int $id)
        {

            $sql = "SELECT * FROM cursos WHERE id = :id";
            $stnt = $this->db->prepare($sql);

            $values = ["id" => $id];

            $stnt->execute($values);
            return $stnt->fetch();
        }

        public function excluir(int $id)
        {

            $sql = "DELETE FROM cursos WHERE id = :id";
            $stnt = $this->db->prepare($sql);

            $values = ["id" => $id];

            return $stnt->execute($values);
        }
    
}
