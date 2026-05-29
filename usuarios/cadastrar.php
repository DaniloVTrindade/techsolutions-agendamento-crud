<?php
include "../auth.php";
include "../conexao.php";
include "../helpers.php";

$erro = "";
$nome_form = "";
$email_form = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome_form = trim($_POST["nome"]);
    $email_form = trim($_POST["email"]);
    $senha_form = $_POST["senha"];

    $nome = mysqli_real_escape_string($conexao, $nome_form);
    $email = mysqli_real_escape_string($conexao, $email_form);

    $consulta = mysqli_query($conexao, "SELECT id FROM usuarios WHERE email = '$email' LIMIT 1");

    if (mysqli_num_rows($consulta) > 0) {
        $erro = "Este email ja esta cadastrado. Use outro email.";
    } else {
        $senha = password_hash($senha_form, PASSWORD_DEFAULT);
        $sql = "INSERT INTO usuarios (nome, email, senha) VALUES ('$nome', '$email', '$senha')";

        if (mysqli_query($conexao, $sql)) {
            header("Location: listar.php?sucesso=cadastrado");
            exit;
        }

        $erro = "Nao foi possivel cadastrar o usuario. Tente novamente.";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar Usuário - TechSolutions</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <aside class="sidebar">
        <div class="logo">TS</div>
        <nav>
            <a href="../dashboard.php">Dashboard</a>
            <a class="active" href="listar.php">Usuários</a>
            <a href="../tarefas/listar.php">Tarefas</a>
            <a href="../logout.php">Sair</a>
        </nav>
    </aside>

    <main class="content">
        <header class="topbar">
            <div>
                <span class="eyebrow">Novo cadastro</span>
                <h1>Cadastrar usuário</h1>
            </div>
        </header>

        <form class="form-panel" method="POST">
            <?php if ($erro != "") { ?>
                <div class="alert"><?php echo e($erro); ?></div>
            <?php } ?>

            <label for="nome">Nome</label>
            <input type="text" id="nome" name="nome" value="<?php echo e($nome_form); ?>" required>

            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?php echo e($email_form); ?>" required>

            <label for="senha">Senha</label>
            <input type="password" id="senha" name="senha" required>

            <div class="form-actions">
                <button type="submit">Salvar</button>
                <a class="button ghost" href="listar.php">Cancelar</a>
            </div>
        </form>
    </main>
</body>
</html>
