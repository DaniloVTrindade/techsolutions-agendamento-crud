<?php
include "../auth.php";
include "../conexao.php";
include "../helpers.php";

$id = isset($_GET["id"]) ? (int) $_GET["id"] : 0;
$erro = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome_form = trim($_POST["nome"]);
    $email_form = trim($_POST["email"]);
    $senha = $_POST["senha"];

    $nome = mysqli_real_escape_string($conexao, $nome_form);
    $email = mysqli_real_escape_string($conexao, $email_form);

    $consulta = mysqli_query($conexao, "SELECT id FROM usuarios WHERE email = '$email' AND id <> $id LIMIT 1");

    if (mysqli_num_rows($consulta) > 0) {
        $erro = "Este email ja pertence a outro usuario.";
    } else {
        if ($senha != "") {
            $senha_hash = password_hash($senha, PASSWORD_DEFAULT);
            $sql = "UPDATE usuarios SET nome = '$nome', email = '$email', senha = '$senha_hash' WHERE id = $id";
        } else {
            $sql = "UPDATE usuarios SET nome = '$nome', email = '$email' WHERE id = $id";
        }

        if (mysqli_query($conexao, $sql)) {
            header("Location: listar.php?sucesso=atualizado");
            exit;
        }

        $erro = "Nao foi possivel atualizar o usuario. Tente novamente.";
    }
}

$resultado = mysqli_query($conexao, "SELECT * FROM usuarios WHERE id = $id");
$usuario = mysqli_fetch_assoc($resultado);

if (!$usuario) {
    header("Location: listar.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Usuário - TechSolutions</title>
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
                <span class="eyebrow">Atualização</span>
                <h1>Editar usuário</h1>
            </div>
        </header>

        <form class="form-panel" method="POST">
            <?php if ($erro != "") { ?>
                <div class="alert"><?php echo e($erro); ?></div>
            <?php } ?>

            <label for="nome">Nome</label>
            <input type="text" id="nome" name="nome" value="<?php echo e($usuario["nome"]); ?>" required>

            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?php echo e($usuario["email"]); ?>" required>

            <label for="senha">Nova senha</label>
            <input type="password" id="senha" name="senha" placeholder="Deixe em branco para manter a senha atual">

            <div class="form-actions">
                <button type="submit">Atualizar</button>
                <a class="button ghost" href="listar.php">Cancelar</a>
            </div>
        </form>
    </main>
</body>
</html>
