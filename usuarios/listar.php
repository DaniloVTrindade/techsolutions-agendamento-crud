<?php
include "../auth.php";
include "../conexao.php";

$resultado = mysqli_query($conexao, "SELECT * FROM usuarios ORDER BY nome");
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
                    <?php while ($usuario = mysqli_fetch_array($resultado)) { ?>
                        <tr>
                            <td><?php echo $usuario["id"]; ?></td>
                            <td><?php echo $usuario["nome"]; ?></td>
                            <td><?php echo $usuario["email"]; ?></td>
                            <td class="row-actions">
                                <a href="editar.php?id=<?php echo $usuario["id"]; ?>">Editar</a>
                                <a class="danger" href="excluir.php?id=<?php echo $usuario["id"]; ?>" onclick="return confirm('Deseja excluir este usuário?')">Excluir</a>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </section>
    </main>
</body>
</html>
