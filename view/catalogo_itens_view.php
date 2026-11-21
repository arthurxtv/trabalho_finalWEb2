<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catálogo de itens</title>
</head>
<body>

    <h1>Catálogo de atividades</h1>

    <p>
        <a href="index.php?acao=home">Voltar ao início</a>
    </p>

    <?php if (empty($itens)): ?>

        <p>Nenhum item disponível no momento.</p>

    <?php else: ?>

        <?php foreach ($itens as $item): ?>

            <article>
                <h2>
                    <?= htmlspecialchars($item['atividade'], ENT_QUOTES, 'UTF-8') ?>
                </h2>

                <p>
                    Modalidade:
                    <?= htmlspecialchars($item['modalidade'], ENT_QUOTES, 'UTF-8') ?>
                </p>

                <p>
                    Preço: R$
                    <?= number_format((float) $item['preco'], 2, ',', '.') ?>
                </p>

                <p>
                    Vagas:
                    <?= (int) $item['vagas'] ?>
                </p>

                <a href="index.php?acao=detalhes_item&id=<?= (int) $item['id'] ?>">
                    Ver detalhes
                </a>
            </article>

            <hr>

        <?php endforeach; ?>

    <?php endif; ?>

</body>
</html>