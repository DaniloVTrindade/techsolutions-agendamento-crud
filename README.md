# TechSolutions - Sistema de Agendamentos

Sistema web em PHP para gerenciar usuários e tarefas internas da empresa TechSolutions.

## Objetivo

Informatizar o controle de agendamentos internos, permitindo login, acesso ao dashboard e operações de cadastro, listagem, edição e exclusão de usuários e tarefas.

## Tecnologias utilizadas

- PHP
- MySQL
- MySQLi
- HTML
- CSS
- XAMPP

## Estrutura do projeto

```text
Crud/
├── assets/
│   └── style.css
├── tarefas/
│   ├── cadastrar.php
│   ├── editar.php
│   ├── excluir.php
│   └── listar.php
├── usuarios/
│   ├── cadastrar.php
│   ├── editar.php
│   ├── excluir.php
│   └── listar.php
├── auth.php
├── banco.sql
├── conexao.php
├── dashboard.php
├── index.php
├── login.php
├── logout.php
├── validar.php
└── README.md
```

## Como instalar

1. Instale o XAMPP.
2. Copie ou clone a pasta do projeto para dentro de `C:\xampp\htdocs`.
3. Se quiser usar o endereço dos exemplos, deixe a pasta com o nome `Crud`.
4. Inicie o Apache e o MySQL no painel do XAMPP.
5. Acesse o phpMyAdmin em `http://localhost/phpmyadmin`.
6. Importe o arquivo `banco.sql`.

## Configuração do banco de dados

O arquivo [banco.sql](banco.sql) cria o banco `empresa_agendamento` com as tabelas:

- `usuarios`
- `tarefas`

Também cria um usuário inicial para testes:

```text
Email: admin@techsolutions.com
Senha: 123456
```

Caso seu MySQL use usuário ou senha diferente do padrão do XAMPP, altere o arquivo [conexao.php](conexao.php):

```php
$servidor = "localhost";
$usuario = "root";
$senha = "";
$banco = "empresa_agendamento";
```

## Como executar no XAMPP

Com Apache e MySQL ligados, acesse:

```text
http://localhost/Crud/
```

Se a pasta tiver outro nome, troque `Crud` pelo nome da pasta clonada.

O sistema redireciona automaticamente para a tela de login.

## Como acessar o sistema

Use o usuário inicial:

```text
Email: admin@techsolutions.com
Senha: 123456
```

Após o login, o usuário será direcionado para o dashboard.

## Como testar as funcionalidades

1. Acesse o sistema pelo navegador.
2. Faça login com o usuário inicial.
3. No menu lateral, clique em `Usuários`.
4. Cadastre, edite e exclua um usuário.
5. No menu lateral, clique em `Tarefas`.
6. Cadastre, edite e exclua uma tarefa.
7. Volte ao dashboard e confira os totais atualizados.
8. Clique em `Sair` para testar o logout.
9. Tente acessar `dashboard.php` sem login para confirmar a proteção por sessão.

## Prints do sistema funcionando

Adicione aqui os prints após executar o projeto no XAMPP:

- Tela de login
- Dashboard
- Listagem de usuários
- Cadastro de usuário
- Listagem de tarefas
- Cadastro de tarefa

## Observações

O projeto utiliza `mysqli`, `$_POST`, `$_GET`, `while`, `if`, `header()`, `session_start()`, `mysqli_query()` e `mysqli_fetch_assoc()` ou `mysqli_fetch_array()`, conforme solicitado na atividade.
