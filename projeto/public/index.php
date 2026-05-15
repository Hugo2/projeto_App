<?php

require_once '../app/controllers/ProdutoController.php';

$controller = new ProdutoController();

if(isset($_GET['excluir'])) {

    $controller->excluir($_GET['excluir']);
}

$produtos = $controller->index();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Sistema de Produtos</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">

    <h1>Sistema de Produtos</h1>

    <a href="../app/views/cadastrar.php" class="btn">
        Novo Produto
    </a>

    <table>

        <thead>
            <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>Preço</th>
                <th>Estoque</th>
                <th>Ações</th>
            </tr>
        </thead>

        <tbody>

            <?php foreach($produtos as $produto): ?>

            <tr>
                <td><?= $produto['id'] ?></td>
                <td><?= $produto['nome'] ?></td>
                <td>R$ <?= $produto['preco'] ?></td>
                <td><?= $produto['estoque'] ?></td>

                <td>
                    <a href="../app/views/editar.php?id=<?= $produto['id'] ?>">
                        Editar
                    </a>

                    |

                    <a href="index.php?excluir=<?= $produto['id'] ?>">
                        Excluir
                    </a>
                </td>
            </tr>

            <?php endforeach; ?>

        </tbody>

    </table>

</div>

</body>
</html>