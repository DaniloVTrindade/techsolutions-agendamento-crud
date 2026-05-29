<?php
include "../auth.php";
include "../conexao.php";

$id = isset($_GET["id"]) ? (int) $_GET["id"] : 0;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = mysqli_real_escape_string($conexao, $_POST["nome"]);
    $email = mysqli_real_escape_string($conexao, $_POST["email"]);
    $senha = $_POST["senha"];

    if ($senha != "") {
        $senha_hash = password_hash($senha, PASSWORD_DEFAULT);
        $sql = "UPDATE usuarios SET nome = '$nome', email = '$email', senha = '$senha_hash' WHERE id = $id";
    } else {
        $sql = "UPDATE usuarios SET nome = '$nome', email = '$email' WHERE id = $id";
    }

    mysqli_query($conexao, $sql);
    header("Location: listar.php");
    exit;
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
            <label for="nome">Nome</label>
            <input type="text" id="nome" name="nome" value="<?php echo $usuario["nome"]; ?>" required>

            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?php echo $usuario["email"]; ?>" required>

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
