<?php

require_once __DIR__ . '/../config/Database.php';

class Funcionario
{

    private $db;

    // Abre a conexão com o banco assim que o model é criado
    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    // SELECT: traz todos os funcionários
    public function listar()
    {

        $stnt = $this->db->query("select * from funcionarios order by id asc");

        return $stnt->fetchAll();
    }

    // INSERT: grava um funcionário novo
    // O "?" antes do tipo (?string, ?float) quer dizer que o valor pode ser null (campo vazio)
    public function salvar(string $nome, ?string $cargo, ?float $salario, ?string $data_admissao, ?string $observacoes, int $ativo)
    {

        $sql = "insert into funcionarios(nome, cargo, salario, data_admissao, observacoes, ativo) values (:nome, :cargo, :salario, :data_admissao, :observacoes, :ativo)";
        $stnt = $this->db->prepare($sql);
        $values = [

            "nome" => $nome,
            "cargo" => $cargo,
            "salario" => $salario,
            "data_admissao" => $data_admissao,
            "observacoes" => $observacoes,
            "ativo" => $ativo

        ];

        return $stnt->execute($values);
    }

    // UPDATE: altera um funcionário existente (o id diz qual)
    public function atualizar(string $nome, ?string $cargo, ?float $salario, ?string $data_admissao, ?string $observacoes, int $ativo, int $id)
    {

        $sql = "UPDATE funcionarios SET nome = :nome, cargo = :cargo, salario = :salario, data_admissao = :data_admissao, observacoes = :observacoes, ativo = :ativo WHERE id = :id";
        $stnt = $this->db->prepare($sql);
        $values = [

            "nome" => $nome,
            "cargo" => $cargo,
            "salario" => $salario,
            "data_admissao" => $data_admissao,
            "observacoes" => $observacoes,
            "ativo" => $ativo,
            "id" => $id

        ];

        return $stnt->execute($values);
    }

    // SELECT de um só: usado para preencher a tela de edição
    public function buscarPorId(int $id)
    {

        $sql = "SELECT * FROM funcionarios WHERE id = :id";
        $stnt = $this->db->prepare($sql);

        $values = ["id" => $id];

        $stnt->execute($values);
        return $stnt->fetch();
    }

    // DELETE: apaga um funcionário
    public function excluir(int $id)
    {

        $sql = "DELETE FROM funcionarios WHERE id = :id";
        $stnt = $this->db->prepare($sql);

        $values = ["id" => $id];

        return $stnt->execute($values);
    }
}
