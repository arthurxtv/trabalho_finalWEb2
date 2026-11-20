<?php
require_once __DIR__ . '/Model.php';

class UsuarioModel extends Model
{
    public function buscarPorEmail(string $email): array|false
    {
        $stmt = $this->pdo->prepare("SELECT id, nome, senha, tipo FROM usuarios WHERE email = :email");
        $stmt->execute(['email' => $email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function cadastrar(string $nome, string $email, string $senhaHash, string $tipo): void
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO usuarios (nome, email, senha, tipo) VALUES (:nome, :email, :senha, :tipo)"
        );
        $stmt->execute([
            'nome' => $nome,
            'email' => $email,
            'senha' => $senhaHash,
            'tipo' => $tipo,
        ]);
    }

    public function autenticar(string $email, string $senha): array|false
    {
        $stmt = $this->pdo->prepare("SELECT id, nome, senha FROM usuarios WHERE email = :email");
        $stmt->execute(['email' => $email]);
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($usuario && password_verify($senha, $usuario['senha'])) {
            return ['id' => $usuario['id'], 'nome' => $usuario['nome']];
        }
        return false;
    }
}