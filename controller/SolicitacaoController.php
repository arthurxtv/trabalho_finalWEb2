<?php

class SolicitacaoController extends Controller
{
    private SolicitacaoModel $solicitacaoModel;

    public function __construct(PDO $pdo)
    {
        $this->solicitacaoModel = new SolicitacaoModel($pdo);
    }

    // Cliente: registrar uma solicitação
    public function solicitar(): void
    {
        $this->exigirPerfil('cliente');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirecionar('catalogo');
        }

        $itemId = filter_input(INPUT_POST, 'item_id', FILTER_VALIDATE_INT);
        $quantidade = 1;

        if (!$itemId || $itemId < 1) {
            $_SESSION['erro_solicitacao'] = 'Atividade inválida.';
            $this->redirecionar('catalogo');
        }

        try {
            $registrada = $this->solicitacaoModel->solicitacao(
                (int) $_SESSION['usuario_id'],
                $itemId,
                $quantidade
            );

            if ($registrada) {
                $_SESSION['sucesso_solicitacao'] = 'Solicitação realizada com sucesso!';
            } else {
                $_SESSION['erro_solicitacao'] = 'Esta atividade não possui vagas disponíveis.';
                $this->redirecionar('catalogo');
            }
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $_SESSION['erro_solicitacao'] = 'Não foi possível realizar a solicitação.';
        }

        $this->redirecionar('minhas_solicitacoes');
    }

    // Cliente: consultar suas solicitações
    public function minhasSolicitacoes(): void
    {
        $this->exigirPerfil('cliente');

        $solicitacoes = $this->solicitacaoModel->consultarSolicitacoes(
            (int) $_SESSION['usuario_id']
        );

        $this->render('minhas_solicitacoes', [
            'solicitacoes' => $solicitacoes
        ]);
    }

    // Cliente: cancelar uma solicitação pendente
    public function cancelar(): void
    {
        $this->exigirPerfil('cliente');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirecionar('minhas_solicitacoes');
        }

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

        if (!$id || $id < 1) {
            $_SESSION['erro_solicitacao'] = 'Solicitação inválida.';
            $this->redirecionar('minhas_solicitacoes');
        }

        try {
            $resultado = $this->solicitacaoModel->cancelarSolicitacao(
                $id,
                (int) $_SESSION['usuario_id']
            );

            if ($resultado) {
                $_SESSION['sucesso_solicitacao'] = 'Solicitação cancelada com sucesso!';
            } else {
                $_SESSION['erro_solicitacao'] = 'Não foi possível cancelar a solicitação.';
            }
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $_SESSION['erro_solicitacao'] = 'Ocorreu um erro ao cancelar a solicitação.';
        }

        $this->redirecionar('minhas_solicitacoes');
    }

    // Administrador: consultar todas as solicitações
    public function listarTodas(): void
    {
        $this->exigirPerfil('admin');

        $solicitacoes = $this->solicitacaoModel->consultarTodasSolicitacoes();

        $this->render('admin_solicitacoes', [
            'solicitacoes' => $solicitacoes
        ]);
    }

    // Administrador: alterar o status de uma solicitação
    public function alterarStatus(): void
    {
        $this->exigirPerfil('admin');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirecionar('solicitacoes');
        }

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        $status = $_POST['status'] ?? '';

        $statusPermitidos = ['Pendente', 'Aprovada', 'Cancelada'];

        if (!$id || $id < 1 || !in_array($status, $statusPermitidos, true)) {
            $_SESSION['erro_solicitacao'] = 'Dados inválidos.';
            $this->redirecionar('solicitacoes');
        }

        try {
            $resultado = $this->solicitacaoModel->alterarStatus($id, $status);

            if ($resultado) {
                $_SESSION['sucesso_solicitacao'] = 'Status atualizado com sucesso!';
            } else {
                $_SESSION['erro_solicitacao'] = 'O status não foi alterado. Verifique a solicitação.';
            }
        } catch (RuntimeException $e) {
            $_SESSION['erro_solicitacao'] = $e->getMessage();
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $_SESSION['erro_solicitacao'] = 'Não foi possível atualizar o status.';
        }

        $this->redirecionar('solicitacoes');
    }
}