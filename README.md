# Fitness Hub

Sistema web em PHP (MVC) para consulta de atividades e solicitação de vagas. Trabalho prático de Aplicações para Web 2 e Laboratório, CEFET-MG Contagem.

## Como rodar localmente (XAMPP)

1. Copie a pasta do projeto para `htdocs` (ex.: `C:\xampp\htdocs\trabalho_finalWEB2`).
2. No XAMPP, inicie **Apache** e **MySQL**.
3. No phpMyAdmin (`http://localhost/phpmyadmin`), importe o arquivo `database/banco.sql`. Ele cria o banco `banco` e insere os dados de teste.
4. Confira `config/conexao.php`: host `localhost`, porta `3306`, banco `banco`, usuário `root`, senha vazia.
5. Acesse `http://localhost/trabalho_finalWEB2/index.php`.

## Usuários de teste

| Perfil  | E-mail            | Senha |
|---------|-------------------|-------|
| admin   | rafael@gmail.com  |       |
| cliente | ana@teste.com     |       |
| cliente | bruno@teste.com   |       |

## Estrutura

```
index.php            sessão, autoload, conexão e rotas
config/conexao.php   conexão PDO
database/banco.sql   criação das tabelas e dados de teste
css/estilo.css       estilos das telas
model/               Model (base) e models por tabela
controller/          Controller (base) e controllers por assunto
view/                telas (somente HTML)
```

## Rotas

Todo pedido passa por `index.php?acao=...`. Ação inexistente responde 404.

## URLs amigáveis (extra)

O sistema aceita endereços como `/itens/editar/2` por meio do arquivo `.htaccess` (mod_rewrite). Sem o `.htaccess`, tudo continua funcionando por `index.php?acao=...`.

Para ativar no XAMPP:

1. Abra `C:\xampp\apache\conf\httpd.conf` e confirme que a linha `LoadModule rewrite_module modules/mod_rewrite.so` está sem `#` no começo.
2. Na seção `<Directory "C:/xampp/htdocs">`, deixe `AllowOverride All`.
3. Reinicie o Apache.
4. Mantenha o `.htaccess` na mesma pasta do `index.php`.

Exemplos: `/catalogo`, `/login`, `/itens`, `/itens/novo`, `/itens/editar/2`, `/itens/detalhes/2`, `/minhas-solicitacoes`, `/solicitacoes`.
