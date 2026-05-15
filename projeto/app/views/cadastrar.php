<?php

require_once '../controllers/ProdutoController.php';

$controller = new ProdutoController();

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $controller->salvar();
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastrar Produto</title>
    <link rel="stylesheet" href="../../public/css/style.css">
</head>
<body>

<div class="container">

    <h1>Novo Produto</h1>

    <form method="POST">

        <input type="text" name="nome" placeholder="Nome do produto" required>

        <textarea name="descricao" placeholder="Descrição"></textarea>

        <input type="number" step="0.01" name="preco" placeholder="Preço" required>

        <input type="number" name="estoque" placeholder="Quantidade em estoque" required>

        <button type="submit">Salvar</button>

    </form>

</div>

</body>
</html>