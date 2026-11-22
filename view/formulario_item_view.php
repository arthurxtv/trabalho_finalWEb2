<?php
$editando = $item !== null;
$sucesso = $_SESSION['sucesso_item'] ?? '';
$erro = $_SESSION['erro_item'] ?? '';

unset($_SESSION['sucesso_item'], $_SESSION['erro_item']);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <base href="<?= htmlspecialchars(BASE_URL) ?>">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fitness Hub | <?= $editando ? 'Editar item' : 'Cadastrar item' ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="css/estilo.css?v=2">
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark navbar-fitness">
        <div class="container py-2">
            <a class="navbar-brand marca" href="<?= htmlspecialchars(rota('home')) ?>">
                <i class="bi bi-activity"></i>
                FITNESS HUB
            </a>

            <form method="post" action="<?= htmlspecialchars(rota('logout')) ?>">
                <button type="submit" class="btn btn-sair">
                    <i class="bi bi-box-arrow-right me-1"></i>
                    Sair
                </button>
            </form>
        </div>
    </nav>

    <section class="hero hero-pagina">
        <div class="container">
            <a class="link-voltar" href="<?= htmlspecialchars(rota('itens')) ?>">
                <i class="bi bi-arrow-left"></i> Voltar aos itens
            </a>

            <h1 class="mt-3">
                <?= $editando ? 'Editar' : 'Cadastrar novo' ?>
                <span class="destaque">item</span>
            </h1>

            <p class="text-white-50 mb-0">
                Preencha os dados da atividade.
            </p>
        </div>
    </section>

    <main class="container conteudo">

        <div class="row justify-content-center">
            <div class="col-12 col-lg-8">

                <?php if ($sucesso !== ''): ?>
                    <div class="alerta alerta-sucesso">
                        <?= htmlspecialchars($sucesso, ENT_QUOTES, 'UTF-8') ?>
                    </div>
                <?php endif; ?>

                <?php if ($erro !== ''): ?>
                    <div class="alerta alerta-erro">
                        <?= htmlspecialchars($erro, ENT_QUOTES, 'UTF-8') ?>
                    </div>
                <?php endif; ?>

                <div class="card-box">

                    <form method="post" action="<?= htmlspecialchars(rota('salvar_item')) ?>">

                        <?php if ($editando): ?>
                            <input
                                type="hidden"
                                name="id"
                                value="<?= (int) $item['id'] ?>"
                            >
                        <?php endif; ?>

                        <div class="mb-3">
                            <label class="form-label" for="atividade">Atividade</label>
                            <input
                                class="form-control"
                                type="text"
                                id="atividade"
                                name="atividade"
                                maxlength="255"
                                required
                                value="<?= $editando ? htmlspecialchars($item['atividade'], ENT_QUOTES, 'UTF-8') : '' ?>"
                            >
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="modalidade">Modalidade</label>
                            <select class="form-select" id="modalidade" name="modalidade" required>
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

                        <div class="row">
                            <div class="col-12 col-md-6 mb-3">
                                <label class="form-label" for="vagas">Vagas</label>
                                <input
                                    class="form-control"
                                    type="number"
                                    id="vagas"
                                    name="vagas"
                                    min="0"
                                    required
                                    value="<?= $editando ? (int) $item['vagas'] : '' ?>"
                                >
                            </div>

                            <div class="col-12 col-md-6 mb-3">
                                <label class="form-label" for="preco">Preço (R$)</label>
                                <input
                                    class="form-control"
                                    type="number"
                                    id="preco"
                                    name="preco"
                                    min="0"
                                    step="0.01"
                                    required
                                    value="<?= $editando ? htmlspecialchars((string) $item['preco'], ENT_QUOTES, 'UTF-8') : '' ?>"
                                >
                            </div>
                        </div>

                        <div class="d-flex gap-2 mt-3">
                            <button type="submit" class="btn-acessar">
                                <?= $editando ? 'Salvar alterações' : 'Cadastrar item' ?>
                            </button>

                            <a href="<?= htmlspecialchars(rota('itens')) ?>" class="btn-secundario">Cancelar</a>
                        </div>

                    </form>

                </div>

            </div>
        </div>

    </main>

    <footer class="container text-center rodape">
        <p class="mb-0">
            Fitness Hub &copy; <?= date('Y') ?>.
            Todos os direitos reservados.
        </p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
