<?php

class Conexao {

    private $host = "localhost";
    private $dbname = "sistema_produtos";
    private $user = "root";
    private $pass = "";

    public function conectar() {

        try {

            $conn = new PDO(
                "mysql:host={$this->host};dbname={$this->dbname}",
                $this->user,
                $this->pass
            );

            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            return $conn;

        } catch(PDOException $e) {
            echo "Erro de conexão: " . $e->getMessage();
        }
    }
}