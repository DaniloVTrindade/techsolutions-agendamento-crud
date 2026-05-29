<?php
include "../auth.php";
include "../conexao.php";

$id = isset($_GET["id"]) ? (int) $_GET["id"] : 0;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $titulo = mysqli_real_escape_string($conexao, $_POST["titulo"]);
    $descricao = mysqli_real_escape_string($conexao, $_POST["descricao"]);
    $data_tarefa = mysqli_real_escape_string($conexao, $_POST["data_tarefa"]);
    $status = mysqli_real_escape_string($conexao, $_POST["status"]);

    $sql = "UPDATE tarefas SET titulo = '$titulo', descricao = '$descricao', data_tarefa = '$data_tarefa', status = '$status' WHERE id = $id";
    mysqli_query($conexao, $sql);

    header("Location: listar.php");
    exit;
}

$resultado = mysqli_query($conexao, "SELECT * FROM tarefas WHERE id = $id");
$tarefa = mysqli_fetch_assoc($resultado);

if (!$tarefa) {
    header("Location: listar.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Tarefa - TechSolutions</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <aside class="sidebar">
        <div class="logo">TS</div>
        <nav>
            <a href="../dashboard.php">Dashboard</a>
            <a href="../usuarios/listar.php">Usuários</a>
            <a class="active" href="listar.php">Tarefas</a>
            <a href="../logout.php">Sair</a>
        </nav>
    </aside>

    <main class="content">
        <header class="topbar">
            <div>
                <span class="eyebrow">Atualização</span>
                <h1>Editar tarefa</h1>
            </div>
        </header>

        <form class="form-panel" method="POST">
            <label for="titulo">Título</label>
            <input type="text" id="titulo" name="titulo" value="<?php echo $tarefa["titulo"]; ?>" required>

            <label for="descricao">Descrição</label>
            <textarea id="descricao" name="descricao" rows="5" required><?php echo $tarefa["descricao"]; ?></textarea>

            <label for="data_tarefa">Data da tarefa</label>
            <input type="date" id="data_tarefa" name="data_tarefa" value="<?php echo $tarefa["data_tarefa"]; ?>" required>

            <label for="status">Status</label>
            <select id="status" name="status" required>
                <option value="Pendente" <?php if ($tarefa["status"] == "Pendente") { echo "selected"; } ?>>Pendente</option>
                <option value="Em andamento" <?php if ($tarefa["status"] == "Em andamento") { echo "selected"; } ?>>Em andamento</option>
                <option value="Concluído" <?php if ($tarefa["status"] == "Concluído") { echo "selected"; } ?>>Concluído</option>
            </select>

            <div class="form-actions">
                <button type="submit">Atualizar</button>
                <a class="button ghost" href="listar.php">Cancelar</a>
            </div>
        </form>
    </main>
</body>
</html>
