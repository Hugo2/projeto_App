<?php

require_once '../controllers/ProdutoController.php';

$controller = new ProdutoController();

$id = $_GET['id'];

$produto = $controller->editar($id);

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $controller->atualizar();
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar Produto</title>
    <link rel="stylesheet" href="../../public/css/style.css">
</head>
<body>

<div class="container">

    <h1>Editar Produto</h1>

    <form method="POST">

        <input type="hidden" name="id" value="<?= $produto['id'] ?>">

        <input
            type="text"
            name="nome"
            value="<?= $produto['nome'] ?>"
        >

        <textarea name="descricao"><?= $produto['descricao'] ?></textarea>

        <input
            type="number"
            step="0.01"
            name="preco"
            value="<?= $produto['preco'] ?>"
        >

        <input
            type="number"
            name="estoque"
            value="<?= $produto['estoque'] ?>"
        >

        <button type="submit">Atualizar</button>

    </form>

</div>

</body>
</html>