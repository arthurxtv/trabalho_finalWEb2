<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro</title>
</head>
<body>
    <h1>Cadastro</h1>

    <?php if ($sucesso !== ''): ?>
        <p><?= htmlspecialchars($sucesso) ?></p>
    <?php endif; ?>

    <?php if ($erros !== []): ?>
        <ul>
            <?php foreach ($erros as $erro): ?>
                <li><?= htmlspecialchars($erro) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form method="post" action="index.php?acao=registrar">
        <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf) ?>">

        <p>
            <label for="nome">Nome</label>
            <input id="nome" name="nome" type="text" value="<?= htmlspecialchars($campos['nome'] ?? '') ?>" required>
        </p>
        <p>
            <label for="email">E-mail</label>
            <input id="email" name="email" type="email" value="<?= htmlspecialchars($campos['email'] ?? '') ?>" required>
        </p>
        <p>
            <label for="senha">Senha</label>
            <input id="senha" name="senha" type="password" required>
        </p>
        <p>
            <label for="confirmar_senha">Confirme a senha</label>
            <input id="confirmar_senha" name="confirmar_senha" type="password" required>
        </p>

        <button type="submit">Cadastrar</button>
    </form>

    <p><a href="index.php?acao=login">Voltar para o login</a></p>
</body>
</html>
