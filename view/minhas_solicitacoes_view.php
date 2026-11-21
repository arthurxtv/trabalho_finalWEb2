<?php
$sucesso = $_SESSION['sucesso_solicitacao'] ?? '';
$erro = $_SESSION['erro_solicitacao'] ?? '';

unset($_SESSION['sucesso_solicitacao'], $_SESSION['erro_solicitacao']);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Minhas solicitações</title>
</head>
<body>

    <h1>Minhas solicitações</h1>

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

    <?php if (empty($solicitacoes)): ?>

        <p>Você ainda não realizou nenhuma solicitação.</p>

    <?php else: ?>

        <table border="1" cellpadding="8" cellspacing="0">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Atividade</th>
                    <th>Quantidade</th>
                    <th>Data</th>
                    <th>Status</th>
                    <th>Ação</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($solicitacoes as $solicitacao): ?>

                    <tr>
                        <td><?= (int) $solicitacao['id'] ?></td>

                        <td>
                            <?= htmlspecialchars($solicitacao['atividade'], ENT_QUOTES, 'UTF-8') ?>
                        </td>

                        <td><?= (int) $solicitacao['quantidade'] ?></td>

                        <td>
                            <?= htmlspecialchars($solicitacao['data_solicitacao'], ENT_QUOTES, 'UTF-8') ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($solicitacao['status'], ENT_QUOTES, 'UTF-8') ?>
                        </td>

                        <td>
                            <?php if ($solicitacao['status'] === 'Pendente'): ?>

                                <form
                                    method="post"
                                    action="index.php?acao=cancelar_solicitacao"
                                    onsubmit="return confirm('Deseja cancelar esta solicitação?');"
                                >
                                    <input
                                        type="hidden"
                                        name="id"
                                        value="<?= (int) $solicitacao['id'] ?>"
                                    >

                                    <button type="submit">Cancelar</button>
                                </form>

                            <?php else: ?>

                                Não disponível

                            <?php endif; ?>
                        </td>
                    </tr>

                <?php endforeach; ?>

            </tbody>
        </table>

    <?php endif; ?>

    <p>
        <a href="index.php?acao=catalogo">Consultar catálogo</a>
    </p>

</body>
</html>