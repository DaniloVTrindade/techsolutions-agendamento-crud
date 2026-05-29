<?php
include "../auth.php";
include "../conexao.php";
include "../helpers.php";

$resultado = mysqli_query($conexao, "SELECT * FROM tarefas ORDER BY data_tarefa DESC, id DESC");
$sucesso = isset($_GET["sucesso"]) ? $_GET["sucesso"] : "";
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tarefas - TechSolutions</title>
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
                <span class="eyebrow">Agendamentos internos</span>
                <h1>Tarefas</h1>
            </div>
            <a class="button" href="cadastrar.php">Nova tarefa</a>
        </header>

        <section class="table-wrap">
            <?php if ($sucesso != "") { ?>
                <div class="notice">Operacao realizada com sucesso.</div>
            <?php } ?>

            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Título</th>
                        <th>Descrição</th>
                        <th>Data</th>
                        <th>Status</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($resultado) == 0) { ?>
                        <tr>
                            <td colspan="6" class="empty">Nenhuma tarefa cadastrada.</td>
                        </tr>
                    <?php } ?>

                    <?php while ($tarefa = mysqli_fetch_assoc($resultado)) { ?>
                        <tr>
                            <td><?php echo e($tarefa["id"]); ?></td>
                            <td><?php echo e($tarefa["titulo"]); ?></td>
                            <td><?php echo e($tarefa["descricao"]); ?></td>
                            <td><?php echo date("d/m/Y", strtotime($tarefa["data_tarefa"])); ?></td>
                            <td><span class="status <?php echo classe_status($tarefa["status"]); ?>"><?php echo e($tarefa["status"]); ?></span></td>
                            <td class="row-actions">
                                <a href="editar.php?id=<?php echo e($tarefa["id"]); ?>">Editar</a>
                                <a class="danger" href="excluir.php?id=<?php echo e($tarefa["id"]); ?>" onclick="return confirm('Deseja excluir esta tarefa?')">Excluir</a>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </section>
    </main>
</body>
</html>
