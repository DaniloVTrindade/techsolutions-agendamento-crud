<?php
session_start();

if (isset($_SESSION["usuario_id"])) {
    header("Location: dashboard.php");
    exit;
}

$erro = isset($_GET["erro"]) ? $_GET["erro"] : "";
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - TechSolutions</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body class="login-page">
    <main class="login-shell">
        <section class="brand-panel">
            <div>
                <span class="brand-mark">TS</span>
                <h1>TechSolutions</h1>
                <p>Sistema interno de agendamentos e tarefas.</p>
            </div>
        </section>

        <section class="login-card">
            <h2>Entrar no sistema</h2>
            <p class="muted">Use seu email e senha para acessar o dashboard.</p>

            <?php if ($erro == "1") { ?>
                <div class="alert">Email ou senha inválidos.</div>
            <?php } ?>

            <form action="validar.php" method="POST">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required>

                <label for="senha">Senha</label>
                <input type="password" id="senha" name="senha" required>

                <button type="submit">Acessar</button>
            </form>
        </section>
    </main>
</body>
</html>
