<?php
require_once __DIR__ . '/Model.php';

class ItemModel extends Model
{
    public function cadastrar(string $atividade, string $modalidade, int $vagas, float $preco): void
    {
        $sql = "INSERT INTO itens (atividade, modalidade, vagas, preco) VALUES (:atividade, :modalidade, :vagas, :preco)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            'atividade' => $atividade,
            'modalidade' => $modalidade,
            'vagas' => $vagas,
            'preco' => $preco
        ]);
    }
    public function listar(): array
    {
        $sql = "SELECT * FROM leituras ORDER BY preco DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function atualizar(int $id, string $atividade, string $modalidade, int $vagas, float $preco): bool
    {
        $sql = "UPDATE itens SET atividade = :atividade, modalidade = :modalidade, vagas = :vagas, preco = :preco WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            ':id' => $id,
            ':atividade' => $atividade,
            ':modalidade' => $modalidade,
            ':vagas' => $vagas,
            ':preco' => $preco
        ]);
    }

    public function deletar(int $id): bool
    {
        $sql = "DELETE FROM itens WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute(['id' => $id]);
    }
}