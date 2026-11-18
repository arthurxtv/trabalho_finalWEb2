<?php

abstract class Controller
{
    protected function render(string $view, array $dados = []): void
    {
        extract($dados, EXTR_SKIP);
        require __DIR__ . '/../view/' . $view . '_view.php';
    }

    protected function redirecionar(string $acao): void
    {
        header('Location: index.php?acao=' . rawurlencode($acao));
        exit;
    }

    protected function exigirLogin(): void
    {
        if (!isset($_SESSION['usuario_id'])) {
            $this->redirecionar('login');
        }
    }

    protected function exigirPerfil(string $perfil): void
    {
        $this->exigirLogin();

        if (($_SESSION['usuario_perfil'] ?? null) !== $perfil) {
            http_response_code(403);
            exit('Acesso negado.');
        }
    }
}