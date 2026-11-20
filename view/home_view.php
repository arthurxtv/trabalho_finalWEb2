<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Página inicial</title>
</head>
<body>
    <h1>Página inicial</h1>
    <p>Olá, <?= htmlspecialchars($nome) ?>.</p>
    <p>Seu perfil é <?= htmlspecialchars($perfil) ?>.</p>

    <form method="post" action="index.php?acao=logout">
        <button type="submit">Sair</button>
    </form>
</body>
</html>
