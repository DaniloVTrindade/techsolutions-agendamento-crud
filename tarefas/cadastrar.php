<?php
include "../auth.php";
include "../conexao.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $titulo = mysqli_real_escape_string($conexao, $_POST["titulo"]);
    $descricao = mysqli_real_escape_string($conexao, $_POST["descricao"]);
    $data_tarefa = mysqli_real_escape_string($conexao, $_POST["data_tarefa"]);
    $status = mysqli_real_escape_string($conexao, $_POST["status"]);

    $sql = "INSERT INTO tarefas (titulo, descricao, data_tarefa, status) VALUES ('$titulo', '$descricao', '$data_tarefa', '$status')";
    mysqli_query($conexao, $sql);

    header("Location: listar.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar Tarefa - TechSolutions</title>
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
                <span class="eyebrow">Novo agendamento</span>
                <h1>Cadastrar tarefa</h1>
            </div>
        </header>

        <form class="form-panel" method="POST">
            <label for="titulo">Título</label>
            <input type="text" id="titulo" name="titulo" required>

            <label for="descricao">Descrição</label>
            <textarea id="descricao" name="descricao" rows="5" required></textarea>

            <label for="data_tarefa">Data da tarefa</label>
            <input type="date" id="data_tarefa" name="data_tarefa" required>

            <label for="status">Status</label>
            <select id="status" name="status" required>
                <option value="Pendente">Pendente</option>
                <option value="Em andamento">Em andamento</option>
                <option value="Concluído">Concluído</option>
            </select>

            <div class="form-actions">
                <button type="submit">Salvar</button>
                <a class="button ghost" href="listar.php">Cancelar</a>
            </div>
        </form>
    </main>
</body>
</html>
