<?php
require_once __DIR__ . '/Model.php';

class SolicitacaoModel extends Model
{
    public function solicitacao(
        $usuario_id,
        $item_id,
        $quantidade
    ): bool {
        $sql = "INSERT INTO solicitacoes (usuario_id, item_id, quantidade) VALUES (:usuario_id, :item_id, :quantidade)";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            'usuario_id' => $usuario_id,
            'item_id' => $item_id,
            'quantidade' => $quantidade
        ]);
    }

    public function consultarSolicitacoes($usuario_id): array
    {
        $sql = "SELECT itens.atividade, itens.modalidade, itens.preco, solicitacoes.* FROM itens itens INNER JOIN solicitacoes solicitacoes ON solicitacoes.item_id = itens.id where solicitacoes.usuario_id = :usuario_id ORDER BY solicitacoes.data_solicitacao DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            'usuario_id' => $usuario_id
        ]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function cancelarSolicitacao($id, $usuario_id): bool
    {
        $sql = "UPDATE solicitacoes SET status = 'Cancelada' WHERE status = 'Pendente' AND usuario_id = :usuario_id AND id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            'id' => $id,
            'usuario_id' => $usuario_id
        ]);
        return $stmt->rowCount() === 1;
    }
    public function consultarTodasSolicitacoes(): array
    {
        $sql = "SELECT solicitacoes.*, usuarios.nome AS nome_usuario, itens.atividade, itens.modalidade FROM solicitacoes solicitacoes INNER JOIN usuarios usuarios ON solicitacoes.usuario_id = usuarios.id INNER JOIN itens itens ON solicitacoes.item_id = itens.id ORDER BY solicitacoes.data_solicitacao DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function alterarStatus(int $id, string $status): bool
    {
        $statusPermitidos = ['Pendente', 'Aprovada', 'Cancelada'];
        if (!in_array($status, $statusPermitidos, true)) {
            return false;
        }
        $sql = "UPDATE solicitacoes SET status = :status WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':id' => $id,
            ':status' => $status
        ]);
        return $stmt->rowCount() === 1;
    }
}