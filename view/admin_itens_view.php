<?php
$sucesso = $_SESSION['sucesso_item'] ?? '';
$erro = $_SESSION['erro_item'] ?? '';

unset($_SESSION['sucesso_item'], $_SESSION['erro_item']);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciar itens</title>
</head>
<body>

    <h1>Gerenciar itens</h1>

    <p>
        <a href="index.php?acao=home">Voltar ao início</a>
    </p>

    <?php if ($sucesso !== ''): ?>
        <p style="color: green;">
            <?= htmlspecialchars($sucesso, ENT_QUOTES, 'UTF-8') ?>
        </p>
    <?php endif; ?>

    <?php if ($erro !== ''): ?>
        <p style="color: red;">
            <?= htmlspecialchars($erro, ENT_QUOTES, 'UTF-8') ?>
        </p>
    <?php endif; ?>

    <p>
        <a href="index.php?acao=novo_item">Cadastrar novo item</a>
    </p>

    <?php if (empty($itens)): ?>

        <p>Nenhum item cadastrado.</p>

    <?php else: ?>

        <table border="1" cellpadding="8" cellspacing="0">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Atividade</th>
                    <th>Modalidade</th>
                    <th>Vagas</th>
                    <th>Preço</th>
                    <th>Ações</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($itens as $item): ?>
                    <tr>
                        <td>
                            <?= (int) $item['id'] ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($item['atividade'], ENT_QUOTES, 'UTF-8') ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($item['modalidade'], ENT_QUOTES, 'UTF-8') ?>
                        </td>

                        <td>
                            <?= (int) $item['vagas'] ?>
                        </td>

                        <td>
                            R$ <?= number_format((float) $item['preco'], 2, ',', '.') ?>
                        </td>

                        <td>
                            <a href="index.php?acao=editar_item&id=<?= (int) $item['id'] ?>">
                                Editar
                            </a>

                            <form
                                method="post"
                                action="index.php?acao=excluir_item"
                                style="display: inline;"
                                onsubmit="return confirm('Deseja realmente excluir este item?');"
                            >
                                <input
                                    type="hidden"
                                    name="id"
                                    value="<?= (int) $item['id'] ?>"
                                >

                                <button type="submit">Excluir</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

    <?php endif; ?>

</body>
</html>