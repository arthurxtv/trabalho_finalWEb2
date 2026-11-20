<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>
<body>
    <h1>Login</h1>

    <?php if ($erro !== ''): ?>
        <p><?= htmlspecialchars($erro) ?></p>
    <?php endif; ?>

    <form method="post" action="index.php?acao=autenticar">
        <p>
            <label for="email">E-mail</label>
            <input id="email" name="email" type="email" value="<?= htmlspecialchars($email) ?>" required>
        </p>
        <p>
            <label for="senha">Senha</label>
            <input id="senha" name="senha" type="password" required>
        </p>

        <button type="submit">Entrar</button>
    </form>

    <p><a href="index.php?acao=cadastro">Criar uma conta</a></p>
</body>
</html>
