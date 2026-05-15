<?php

require_once __DIR__ . '/../models/Produto.php';

class ProdutoController {

    private $produto;

    public function __construct() {

        $this->produto = new Produto();
    }

    // LISTAR PRODUTOS
    public function index() {

        return $this->produto->listar();
    }

    // SALVAR PRODUTO
    public function salvar() {

        $nome = $_POST['nome'];
        $descricao = $_POST['descricao'];
        $preco = $_POST['preco'];
        $estoque = $_POST['estoque'];

        $this->produto->salvar(
            $nome,
            $descricao,
            $preco,
            $estoque
        );

        header('Location: ../../public/index.php');
    }

    // BUSCAR PRODUTO POR ID
    public function editar($id) {

        return $this->produto->buscarPorId($id);
    }

    // ATUALIZAR PRODUTO
    public function atualizar() {

        $id = $_POST['id'];
        $nome = $_POST['nome'];
        $descricao = $_POST['descricao'];
        $preco = $_POST['preco'];
        $estoque = $_POST['estoque'];

        $this->produto->atualizar(
            $id,
            $nome,
            $descricao,
            $preco,
            $estoque
        );

        header('Location: ../../public/index.php');
    }

    // EXCLUIR PRODUTO
    public function excluir($id) {

        $this->produto->excluir($id);

        header('Location: ../../public/index.php');
    }
}