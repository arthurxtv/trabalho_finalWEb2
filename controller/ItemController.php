<?php

class ItemController extends Controller
{
    private ItemModel $itemModel;

    public function __construct(PDO $pdo)
    {
        $this->itemModel = new ItemModel($pdo);
    }


    public function listar(): void
    {
        $this->exigirPerfil('admin');

        $itens = $this->itemModel->listar();

        $this->render('admin_itens', [
            'itens' => $itens
        ]);
    }


    public function formulario(): void
    {
        $this->exigirPerfil('admin');

        $this->render('formulario_item', [
            'item' => null
        ]);
    }


    public function editar(): void
    {
        $this->exigirPerfil('admin');

        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if (!$id || $id < 1) {
            $this->redirecionar('itens');
        }

        $itens = $this->itemModel->listar();
        $item = null;

        foreach ($itens as $registro) {
            if ((int) $registro['id'] === $id) {
                $item = $registro;
                break;
            }
        }

        if (!$item) {
            http_response_code(404);
            exit('Item não encontrado.');
        }

        $this->render('formulario_item', [
            'item' => $item
        ]);
    }


    
    public function salvar(): void
    {
        $this->exigirPerfil('admin');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirecionar('itens');
        }

        // Valida ID (se vazio, significa cadastro novo)
        $idRecebido = trim((string) ($_POST['id'] ?? ''));
        $id = null;

        if ($idRecebido !== '') {
            $id = filter_var($idRecebido, FILTER_VALIDATE_INT);

            if ($id === false || $id < 1) {
                $_SESSION['erro_item'] = 'ID inválido.';
                $this->redirecionar('itens');
            }
        }

        // Recebe os dados do formulário
        $atividade = trim((string) ($_POST['atividade'] ?? ''));
        $modalidade = trim((string) ($_POST['modalidade'] ?? ''));

        $vagas = filter_var(
            $_POST['vagas'] ?? null,
            FILTER_VALIDATE_INT
        );

        $preco = filter_var(
            $_POST['preco'] ?? null,
            FILTER_VALIDATE_FLOAT
        );

        // Valida os campos
        if (
            $atividade === ''
            || $modalidade === ''
            || $vagas === false
            || $vagas === null
            || $vagas < 0
            || $preco === false
            || $preco === null
            || $preco < 0
        ) {
            $_SESSION['erro_item'] = 'Preencha os campos corretamente.';
            $this->redirecionar($id ? 'editar_item&id=' . $id : 'novo_item');
        }

        try {
            if ($id !== null) {
                // Atualiza um item existente
                $this->itemModel->atualizar(
                    $id,
                    $atividade,
                    $modalidade,
                    $vagas,
                    $preco
                );
            } else {
                // Cadastra um item novo
                $this->itemModel->cadastrar(
                    $atividade,
                    $modalidade,
                    $vagas,
                    $preco
                );
            }

            $_SESSION['sucesso_item'] = 'Item salvo com sucesso!';

        } catch (PDOException $e) {
            error_log($e->getMessage());

            $_SESSION['erro_item'] = 'Não foi possível salvar o item.';
        }

        $this->redirecionar('itens');
    }



    public function excluir(): void
    {
        $this->exigirPerfil('admin');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirecionar('itens');
        }

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

        if (!$id || $id < 1) {
            $this->redirecionar('itens');
        }

        try {
            $this->itemModel->deletar($id);
            $_SESSION['sucesso_item'] = 'Item excluído com sucesso!';
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $_SESSION['erro_item'] = 'Não foi possível excluir o item.';
        }

        $this->redirecionar('itens');
    }

    public function catalogo(): void
    {
        $itens = $this->itemModel->listar();

        $this->render('catalogo_itens', [
            'itens' => $itens,
            'logado' => isset($_SESSION['usuario_id'])
        ]);
    }

    public function detalhes(): void
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if (!$id || $id < 1) {
            $this->redirecionar('catalogo');
        }

        $itens = $this->itemModel->listar();
        $itemEncontrado = null;

        foreach ($itens as $registro) {
            if ((int) $registro['id'] === $id) {
                $itemEncontrado = $registro;
                break;
            }
        }

        if (!$itemEncontrado) {
            http_response_code(404);
            exit('Item não encontrado.');
        }

        $this->render('detalhes_item', [
            'item' => $itemEncontrado,
            'logado' => isset($_SESSION['usuario_id'])
        ]);
    }
}