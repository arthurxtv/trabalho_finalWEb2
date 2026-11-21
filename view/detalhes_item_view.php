<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalhes do item</title>
</head>
<body>

    <h1>Detalhes da atividade</h1>

    <h2>
        <?= htmlspecialchars($item['atividade'], ENT_QUOTES, 'UTF-8') ?>
    </h2>

    <p>
        <strong>Modalidade:</strong>
        <?= htmlspecialchars($item['modalidade'], ENT_QUOTES, 'UTF-8') ?>
    </p>

    <p>
        <strong>Quantidade de vagas:</strong>
        <?= (int) $item['vagas'] ?>
    </p>

    <p>
        <strong>Preço:</strong>
        R$ <?= number_format((float) $item['preco'], 2, ',', '.') ?>
    </p>

    <hr>

    <h2>Solicitar atividade</h2>

    <form method="post" action="index.php?acao=solicitar_item">

        <input
            type="hidden"
            name="item_id"
            value="<?= (int) $item['id'] ?>"
        >

        <label for="quantidade">Quantidade:</label>

        <input
            type="number"
            id="quantidade"
            name="quantidade"
            min="1"
            required
        >

        <button type="submit">Realizar solicitação</button>

    </form>

    <p>
        <a href="index.php?acao=catalogo">Voltar ao catálogo</a>
    </p>

</body>
</html>