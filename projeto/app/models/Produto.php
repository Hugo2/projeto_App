<?php

require_once __DIR__ . '/../database/Conexao.php';

class Produto {

    private $conn;
    private $table = "produtos";

    public function __construct() {

        $database = new Conexao();
        $this->conn = $database->conectar();
    }

    public function listar() {

        $sql = "SELECT * FROM {$this->table} ORDER BY id DESC";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function salvar($nome, $descricao, $preco, $estoque) {

        $sql = "INSERT INTO {$this->table}
                (nome, descricao, preco, estoque)
                VALUES
                (:nome, :descricao, :preco, :estoque)";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ':nome' => $nome,
            ':descricao' => $descricao,
            ':preco' => $preco,
            ':estoque' => $estoque
        ]);
    }

    public function buscarPorId($id) {

        $sql = "SELECT * FROM {$this->table} WHERE id = :id";

        $stmt = $this->conn->prepare($sql);

        $stmt->execute([
            ':id' => $id
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function atualizar($id, $nome, $descricao, $preco, $estoque) {

        $sql = "UPDATE {$this->table}
                SET
                    nome = :nome,
                    descricao = :descricao,
                    preco = :preco,
                    estoque = :estoque
                WHERE id = :id";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ':id' => $id,
            ':nome' => $nome,
            ':descricao' => $descricao,
            ':preco' => $preco,
            ':estoque' => $estoque
        ]);
    }

    public function excluir($id) {
          $sql = "DELETE FROM {$this->table} WHERE id = :id";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ':id' => $id
        ]);
    }
}