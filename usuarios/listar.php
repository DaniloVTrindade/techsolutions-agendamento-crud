<?php
include "../auth.php";
include "../conexao.php";
include "../helpers.php";

$resultado = mysqli_query($conexao, "SELECT * FROM usuarios ORDER BY nome");
$sucesso = isset($_GET["sucesso"]) ? $_GET["sucesso"] : "";
$erro = isset($_GET["erro"]) ? $_GET["erro"] : "";
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Usuários - TechSolutions</title>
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
                <span class="eyebrow">Gestão de acesso</span>
                <h1>Usuários</h1>
            </div>
            <a class="button" href="cadastrar.php">Novo usuário</a>
        </header>

        <section class="table-wrap">
            <?php if ($sucesso != "") { ?>
                <div class="notice">Operacao realizada com sucesso.</div>
            <?php } ?>

            <?php if ($erro == "usuario_logado") { ?>
                <div class="alert">Voce nao pode excluir o usuario que esta logado no sistema.</div>
            <?php } ?>

            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>Email</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($resultado) == 0) { ?>
                        <tr>
                            <td colspan="4" class="empty">Nenhum usuario cadastrado.</td>
                        </tr>
                    <?php } ?>

                    <?php while ($usuario = mysqli_fetch_array($resultado)) { ?>
                        <tr>
                            <td><?php echo e($usuario["id"]); ?></td>
                            <td><?php echo e($usuario["nome"]); ?></td>
                            <td><?php echo e($usuario["email"]); ?></td>
                            <td class="row-actions">
                                <a href="editar.php?id=<?php echo e($usuario["id"]); ?>">Editar</a>
                                <?php if ($usuario["id"] != $_SESSION["usuario_id"]) { ?>
                                    <a class="danger" href="excluir.php?id=<?php echo e($usuario["id"]); ?>" onclick="return confirm('Deseja excluir este usuario?')">Excluir</a>
                                <?php } ?>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </section>
    </main>
</body>
</html>
