<?php
$editando = $item !== null;
$sucesso = $_SESSION['sucesso_item'] ?? '';
$erro = $_SESSION['erro_item'] ?? '';

unset($_SESSION['sucesso_item'], $_SESSION['erro_item']);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $editando ? 'Editar item' : 'Cadastrar item' ?></title>
</head>
<body>

    <h1>
        <?= $editando ? 'Editar item' : 'Cadastrar novo item' ?>
    </h1>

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

    <form method="post" action="index.php?acao=salvar_item">

        <?php if ($editando): ?>
            <input
                type="hidden"
                name="id"
                value="<?= (int) $item['id'] ?>"
            >
        <?php endif; ?>

        <div>
            <label for="atividade">Atividade:</label>
            <input
                type="text"
                id="atividade"
                name="atividade"
                maxlength="255"
                required
                value="<?= $editando ? htmlspecialchars($item['atividade'], ENT_QUOTES, 'UTF-8') : '' ?>"
            >
        </div>

        <br>

        <div>
            <label for="modalidade">Modalidade:</label>
            <select id="modalidade" name="modalidade" required>
                <option value="">Selecione</option>

                <option
                    value="Individual"
                    <?= $editando && $item['modalidade'] === 'Individual' ? 'selected' : '' ?>
                >
                    Individual
                </option>

                <option
                    value="Coletiva"
                    <?= $editando && $item['modalidade'] === 'Coletiva' ? 'selected' : '' ?>
                >
                    Coletiva
                </option>
            </select>
        </div>

        <br>

        <div>
            <label for="vagas">Vagas:</label>
            <input
                type="number"
                id="vagas"
                name="vagas"
                min="0"
                required
                value="<?= $editando ? (int) $item['vagas'] : '' ?>"
            >
        </div>

        <br>

        <div>
            <label for="preco">Preço (R$):</label>
            <input
                type="number"
                id="preco"
                name="preco"
                min="0"
                step="0.01"
                required
                value="<?= $editando ? htmlspecialchars((string) $item['preco'], ENT_QUOTES, 'UTF-8') : '' ?>"
            >
        </div>

        <br>

        <button type="submit">
            <?= $editando ? 'Salvar alterações' : 'Cadastrar item' ?>
        </button>

        <a href="index.php?acao=itens">Cancelar</a>

    </form>

</body>
</html>