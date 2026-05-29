<?php
include "auth.php";
include "conexao.php";
include "helpers.php";

$total_usuarios = 0;
$total_tarefas = 0;
$pendentes = 0;
$concluidas = 0;

$resultado_usuarios = mysqli_query($conexao, "SELECT COUNT(*) AS total FROM usuarios");
if ($resultado_usuarios) {
    $linha = mysqli_fetch_assoc($resultado_usuarios);
    $total_usuarios = $linha["total"];
}

$resultado_tarefas = mysqli_query($conexao, "SELECT COUNT(*) AS total FROM tarefas");
if ($resultado_tarefas) {
    $linha = mysqli_fetch_assoc($resultado_tarefas);
    $total_tarefas = $linha["total"];
}

$resultado_pendentes = mysqli_query($conexao, "SELECT COUNT(*) AS total FROM tarefas WHERE status = 'Pendente'");
if ($resultado_pendentes) {
    $linha = mysqli_fetch_assoc($resultado_pendentes);
    $pendentes = $linha["total"];
}

$resultado_concluidas = mysqli_query($conexao, "SELECT COUNT(*) AS total FROM tarefas WHERE status = 'Concluído'");
if ($resultado_concluidas) {
    $linha = mysqli_fetch_assoc($resultado_concluidas);
    $concluidas = $linha["total"];
}

$tarefas_recentes = mysqli_query($conexao, "SELECT * FROM tarefas ORDER BY data_tarefa DESC, id DESC LIMIT 5");
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - TechSolutions</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <aside class="sidebar">
        <div class="logo">TS</div>
        <nav>
            <a class="active" href="dashboard.php">Dashboard</a>
            <a href="usuarios/listar.php">Usuários</a>
            <a href="tarefas/listar.php">Tarefas</a>
            <a href="logout.php">Sair</a>
        </nav>
    </aside>

    <main class="content">
        <header class="topbar">
            <div>
                <span class="eyebrow">Painel interno</span>
                <h1>Dashboard</h1>
            </div>
            <p>Olá, <?php echo e($_SESSION["usuario_nome"]); ?></p>
        </header>

        <section class="cards">
            <article class="card">
                <span>Usuários</span>
                <strong><?php echo $total_usuarios; ?></strong>
            </article>
            <article class="card">
                <span>Tarefas</span>
                <strong><?php echo $total_tarefas; ?></strong>
            </article>
            <article class="card">
                <span>Pendentes</span>
                <strong><?php echo $pendentes; ?></strong>
            </article>
            <article class="card">
                <span>Concluídas</span>
                <strong><?php echo $concluidas; ?></strong>
            </article>
        </section>

        <section class="actions">
            <a class="button" href="usuarios/cadastrar.php">Cadastrar usuário</a>
            <a class="button secondary" href="tarefas/cadastrar.php">Cadastrar tarefa</a>
        </section>

        <section class="panel">
            <div class="panel-header">
                <h2>Tarefas recentes</h2>
                <a href="tarefas/listar.php">Ver todas</a>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>Título</th>
                        <th>Data</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!$tarefas_recentes || mysqli_num_rows($tarefas_recentes) == 0) { ?>
                        <tr>
                            <td colspan="3" class="empty">Nenhuma tarefa cadastrada.</td>
                        </tr>
                    <?php } ?>

                    <?php while ($tarefa = mysqli_fetch_assoc($tarefas_recentes)) { ?>
                        <tr>
                            <td><?php echo e($tarefa["titulo"]); ?></td>
                            <td><?php echo date("d/m/Y", strtotime($tarefa["data_tarefa"])); ?></td>
                            <td><span class="status <?php echo classe_status($tarefa["status"]); ?>"><?php echo e($tarefa["status"]); ?></span></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </section>
    </main>
</body>
</html>
