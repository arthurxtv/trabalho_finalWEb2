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
    <title>Gerenciar solicitações</title>
</head>
<body>

    <h1>Gerenciar solicitações</h1>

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

        <p>Nenhuma solicitação cadastrada.</p>

    <?php else: ?>

        <table border="1" cellpadding="8" cellspacing="0">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Cliente</th>
                    <th>Atividade</th>
                    <th>Quantidade</th>
                    <th>Data</th>
                    <th>Status</th>
                    <th>Alterar status</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($solicitacoes as $solicitacao): ?>

                    <tr>
                        <td><?= (int) $solicitacao['id'] ?></td>

                        <td>
                            <?= htmlspecialchars($solicitacao['nome_usuario'], ENT_QUOTES, 'UTF-8') ?>
                        </td>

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
                            <form method="post" action="index.php?acao=alterar_status_solicitacao">

                                <input
                                    type="hidden"
                                    name="id"
                                    value="<?= (int) $solicitacao['id'] ?>"
                                >

                                <select name="status" required>
                                    <option value="Pendente"
                                        <?= $solicitacao['status'] === 'Pendente' ? 'selected' : '' ?>>
                                        Pendente
                                    </option>

                                    <option value="Aprovada"
                                        <?= $solicitacao['status'] === 'Aprovada' ? 'selected' : '' ?>>
                                        Aprovada
                                    </option>

                                    <option value="Cancelada"
                                        <?= $solicitacao['status'] === 'Cancelada' ? 'selected' : '' ?>>
                                        Cancelada
                                    </option>
                                </select>

                                <button type="submit">Atualizar</button>

                            </form>
                        </td>
                    </tr>

                <?php endforeach; ?>

            </tbody>
        </table>

    <?php endif; ?>

</body>
</html>